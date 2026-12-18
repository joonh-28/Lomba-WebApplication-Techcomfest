@php
    $cropperId = $cropperId ?? 'imageCropper';
    $inputId = $inputId ?? 'image';
    $inputName = $inputName ?? 'image';
    $imageUrl = $imageUrl ?? null;
    $alt = $alt ?? 'Image preview';
    $aspect = $aspect ?? '1 / 1';
    $maxWidth = $maxWidth ?? 1200;
    $filePrefix = $filePrefix ?? 'crop';
    $help = $help ?? 'Drag to position, pinch or scroll to zoom, then save.';
    $required = $required ?? false;
    $cropZoomName = $cropZoomName ?? $inputName.'_crop_zoom';
    $cropXName = $cropXName ?? $inputName.'_crop_x';
    $cropYName = $cropYName ?? $inputName.'_crop_y';
    $originalName = $originalName ?? $inputName.'_original';
    $cropZoom = old($cropZoomName, $cropZoom ?? 100);
    $cropX = old($cropXName, $cropX ?? 50);
    $cropY = old($cropYName, $cropY ?? 50);
@endphp

<p style="color: var(--text-secondary, var(--sa-muted)); font-size: 13px; margin-bottom: 0.5rem;">{{ $help }}</p>

<div id="{{ $cropperId }}"
     role="img"
     tabindex="0"
     aria-label="{{ $alt }}, drag to reposition and scroll to zoom"
     style="position: relative; width: 100%; max-width: 460px; aspect-ratio: {{ $aspect }}; overflow: hidden; border-radius: var(--radius-md, var(--sa-radius-md)); background: var(--color-bg-tertiary, var(--sa-surface-soft)); box-shadow: var(--shadow-sm, var(--sa-shadow-sm)); cursor: grab; touch-action: none; user-select: none; {{ $imageUrl ? '' : 'display: none;' }}">
    <img id="{{ $cropperId }}Image"
         @if($imageUrl) src="{{ $imageUrl }}" @endif
         alt="{{ $alt }}"
         draggable="false"
         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; max-width: none; object-fit: cover; pointer-events: none; user-select: none; -webkit-user-drag: none;">
</div>

<div id="{{ $cropperId }}ZoomWrapper" style="display: {{ $imageUrl ? 'flex' : 'none' }}; align-items: center; gap: 0.75rem; max-width: 460px; margin-top: 0.75rem;">
    <label for="{{ $cropperId }}Zoom" style="margin: 0; font-size: 13px; color: var(--text-secondary, var(--sa-muted)); white-space: nowrap;">Zoom</label>
    <input type="range" id="{{ $cropperId }}Zoom" min="100" max="300" step="5" value="100"
           style="flex: 1; padding: 0; border: none; background: transparent; box-shadow: none; height: auto; cursor: pointer; accent-color: var(--color-primary-medium, var(--sa-primary));">
    <span id="{{ $cropperId }}ZoomValue" style="font-size: 13px; color: var(--text-secondary, var(--sa-muted)); min-width: 44px; text-align: right;">100%</span>
</div>

<input type="file" id="{{ $inputId }}" name="{{ $inputName }}" accept="image/*" @if($required) required @endif>
<input type="hidden" id="{{ $cropperId }}CropZoom" name="{{ $cropZoomName }}" value="{{ $cropZoom }}">
<input type="hidden" id="{{ $cropperId }}CropX" name="{{ $cropXName }}" value="{{ $cropX }}">
<input type="hidden" id="{{ $cropperId }}CropY" name="{{ $cropYName }}" value="{{ $cropY }}">
<input type="file" id="{{ $inputId }}Original" name="{{ $originalName }}" accept="image/*" hidden>

<script>
    (() => {
        const cropper = document.getElementById(@json($cropperId));
        const image = document.getElementById(@json($cropperId.'Image'));
        const zoomInput = document.getElementById(@json($cropperId.'Zoom'));
        const zoomValue = document.getElementById(@json($cropperId.'ZoomValue'));
        const zoomWrapper = document.getElementById(@json($cropperId.'ZoomWrapper'));
        const fileInput = document.getElementById(@json($inputId));
        const originalInput = document.getElementById(@json($inputId.'Original'));
        const cropZoomInput = document.getElementById(@json($cropperId.'CropZoom'));
        const cropXInput = document.getElementById(@json($cropperId.'CropX'));
        const cropYInput = document.getElementById(@json($cropperId.'CropY'));
        const form = fileInput ? fileInput.form : null;

        if (!cropper || !image || !form) {
            return;
        }

        const maxWidth = {{ (int) $maxWidth }};
        const filePrefix = @json($filePrefix);
        const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
        const viewSize = () => {
            const box = cropper.getBoundingClientRect();

            return { width: box.width, height: box.height };
        };

        // Image box in preview pixels: baseW/baseH is the cover size, left/top its top-left.
        const state = { zoom: 1, left: 0, top: 0, baseW: 0, baseH: 0 };
        const pointers = new Map();
        let drag = null;
        let pinch = null;
        let resetOnLoad = false;
        let dirty = false;
        let submitting = false;
        let objectUrl = null;

        const clampState = () => {
            const { width, height } = viewSize();

            state.left = clamp(state.left, width - state.baseW * state.zoom, 0);
            state.top = clamp(state.top, height - state.baseH * state.zoom, 0);
        };

        const render = () => {
            image.style.width = `${state.baseW * state.zoom}px`;
            image.style.height = `${state.baseH * state.zoom}px`;
            image.style.left = `${state.left}px`;
            image.style.top = `${state.top}px`;

            const percent = Math.round(state.zoom * 100);
            zoomInput.value = percent;
            zoomValue.textContent = `${percent}%`;
        };

        const markDirty = () => {
            dirty = true;
        };

        const setup = (reset) => {
            const naturalWidth = image.naturalWidth || 1;
            const naturalHeight = image.naturalHeight || 1;
            const { width, height } = viewSize();
            const cover = Math.max(width / naturalWidth, height / naturalHeight);

            state.baseW = naturalWidth * cover;
            state.baseH = naturalHeight * cover;

            if (reset) {
                state.zoom = 1;
                state.left = (width - state.baseW) / 2;
                state.top = (height - state.baseH) / 2;
            } else {
                const parsedZoom = parseFloat(cropZoomInput?.value);
                const parsedX = parseFloat(cropXInput?.value);
                const parsedY = parseFloat(cropYInput?.value);
                const zoom = clamp(Number.isFinite(parsedZoom) ? parsedZoom : 100, 100, 300) / 100;
                const focusX = clamp(Number.isFinite(parsedX) ? parsedX : 50, 0, 100) / 100;
                const focusY = clamp(Number.isFinite(parsedY) ? parsedY : 50, 0, 100) / 100;

                state.zoom = zoom;
                state.left = width / 2 - focusX * state.baseW * zoom;
                state.top = height / 2 - focusY * state.baseH * zoom;
            }

            clampState();
            render();
        };

        const writeCropFields = () => {
            if (!cropZoomInput || !cropXInput || !cropYInput || !state.baseW) {
                return;
            }

            const { width, height } = viewSize();
            const zoom = state.zoom;
            const focusX = clamp(((width / 2 - state.left) / (state.baseW * zoom)) * 100, 0, 100);
            const focusY = clamp(((height / 2 - state.top) / (state.baseH * zoom)) * 100, 0, 100);

            cropZoomInput.value = String(Math.round(zoom * 100));
            cropXInput.value = String(Math.round(focusX * 100) / 100);
            cropYInput.value = String(Math.round(focusY * 100) / 100);
        };

        // Keep the content under the focal point in place while zooming.
        const setZoom = (nextZoom, focalX, focalY) => {
            const { width, height } = viewSize();
            nextZoom = clamp(nextZoom, 1, 3);
            focalX = focalX === undefined ? width / 2 : focalX;
            focalY = focalY === undefined ? height / 2 : focalY;

            if (Math.abs(nextZoom - state.zoom) < 0.0001) {
                render();

                return;
            }

            const pointX = (focalX - state.left) / state.zoom;
            const pointY = (focalY - state.top) / state.zoom;
            state.zoom = nextZoom;
            state.left = focalX - pointX * nextZoom;
            state.top = focalY - pointY * nextZoom;
            clampState();
            render();
            markDirty();
        };

        const onImageReady = () => {
            if (!image.naturalWidth) {
                return;
            }

            const wasNewFile = resetOnLoad;
            setup(resetOnLoad);
            resetOnLoad = false;
            dirty = wasNewFile;
        };

        image.addEventListener('load', onImageReady);
        cropper.addEventListener('dragstart', (event) => event.preventDefault());

        if (image.complete && image.naturalWidth) {
            onImageReady();
        }

        zoomInput.addEventListener('input', () => {
            setZoom((parseInt(zoomInput.value, 10) || 100) / 100);
        });

        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];

            if (!file) {
                return;
            }

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }

            objectUrl = URL.createObjectURL(file);
            resetOnLoad = true;
            dirty = true;
            image.src = objectUrl;
            cropper.style.display = 'block';
            zoomWrapper.style.display = 'flex';

            if (originalInput && typeof DataTransfer !== 'undefined') {
                const transfer = new DataTransfer();
                transfer.items.add(file);

                try {
                    originalInput.files = transfer.files;
                } catch (error) {
                    // Leave the original field empty; the server keeps the previous original.
                }
            }
        });

        const startDrag = (pointerId, x, y) => {
            drag = { id: pointerId, x, y, left: state.left, top: state.top };
        };

        cropper.addEventListener('pointerdown', (event) => {
            if (!image.naturalWidth) {
                return;
            }

            event.preventDefault();
            cropper.setPointerCapture(event.pointerId);
            pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
            cropper.style.cursor = 'grabbing';

            if (pointers.size === 1) {
                startDrag(event.pointerId, event.clientX, event.clientY);

                return;
            }

            drag = null;
            const [first, second] = [...pointers.values()];
            const box = cropper.getBoundingClientRect();
            const midX = (first.x + second.x) / 2 - box.left;
            const midY = (first.y + second.y) / 2 - box.top;

            pinch = {
                distance: Math.hypot(first.x - second.x, first.y - second.y) || 1,
                zoom: state.zoom,
                pointX: (midX - state.left) / state.zoom,
                pointY: (midY - state.top) / state.zoom,
            };
        });

        cropper.addEventListener('pointermove', (event) => {
            if (!pointers.has(event.pointerId)) {
                return;
            }

            pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });

            if (pointers.size >= 2 && pinch) {
                const [first, second] = [...pointers.values()];
                const distance = Math.hypot(first.x - second.x, first.y - second.y) || 1;
                const box = cropper.getBoundingClientRect();
                const midX = (first.x + second.x) / 2 - box.left;
                const midY = (first.y + second.y) / 2 - box.top;

                state.zoom = clamp(pinch.zoom * (distance / pinch.distance), 1, 3);
                state.left = midX - pinch.pointX * state.zoom;
                state.top = midY - pinch.pointY * state.zoom;
                clampState();
                render();
                markDirty();

                return;
            }

            if (drag && drag.id === event.pointerId) {
                state.left = drag.left + (event.clientX - drag.x);
                state.top = drag.top + (event.clientY - drag.y);
                clampState();
                render();
                markDirty();
            }
        });

        const endPointer = (event) => {
            pointers.delete(event.pointerId);

            if (pointers.size < 2) {
                pinch = null;
            }

            if (pointers.size === 0) {
                drag = null;
                cropper.style.cursor = 'grab';
            } else if (pointers.size === 1) {
                const [pointerId, point] = [...pointers.entries()][0];
                startDrag(pointerId, point.x, point.y);
            }
        };

        ['pointerup', 'pointercancel'].forEach((eventName) => {
            cropper.addEventListener(eventName, endPointer);
        });

        cropper.addEventListener('wheel', (event) => {
            if (!image.naturalWidth) {
                return;
            }

            event.preventDefault();
            const box = cropper.getBoundingClientRect();
            const factor = Math.exp(-event.deltaY * 0.0015);
            setZoom(state.zoom * factor, event.clientX - box.left, event.clientY - box.top);
        }, { passive: false });

        cropper.addEventListener('keydown', (event) => {
            const steps = {
                ArrowLeft: [10, 0],
                ArrowRight: [-10, 0],
                ArrowUp: [0, 10],
                ArrowDown: [0, -10],
            };
            const step = steps[event.key];

            if (!step) {
                return;
            }

            event.preventDefault();
            state.left += step[0];
            state.top += step[1];
            clampState();
            render();
            markDirty();
        });

        // Replace the upload with the exact crop shown in the preview.
        form.addEventListener('submit', (event) => {
            if (!dirty || submitting || !image.naturalWidth || !state.baseW) {
                return;
            }

            event.preventDefault();
            submitting = true;
            writeCropFields();

            const { width, height } = viewSize();
            const displayScale = (state.baseW * state.zoom) / image.naturalWidth;
            const sourceX = clamp(-state.left / displayScale, 0, image.naturalWidth);
            const sourceY = clamp(-state.top / displayScale, 0, image.naturalHeight);
            const sourceWidth = Math.min(width / displayScale, image.naturalWidth - sourceX);
            const sourceHeight = Math.min(height / displayScale, image.naturalHeight - sourceY);
            let isPng = fileInput.files[0]
                ? fileInput.files[0].type === 'image/png'
                : /\.(png|gif)(\?|$)/i.test(image.src);
            const canvas = document.createElement('canvas');

            canvas.width = Math.max(1, Math.min(maxWidth, Math.round(sourceWidth)));
            canvas.height = Math.max(1, Math.round(canvas.width * (height / width)));

            const context = canvas.getContext('2d');

            if (!isPng) {
                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
            }

            context.drawImage(image, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, canvas.width, canvas.height);

            const submitForm = () => form.submit();

            const finish = (blob) => {
                if (!blob || typeof DataTransfer === 'undefined') {
                    submitForm();

                    return;
                }

                const png = blob.type === 'image/png';
                const transfer = new DataTransfer();
                transfer.items.add(new File([blob], `${filePrefix}.${png ? 'png' : 'jpg'}`, { type: blob.type }));

                try {
                    fileInput.files = transfer.files;
                } catch (error) {
                    submitForm();

                    return;
                }

                submitForm();
            };

            canvas.toBlob((blob) => {
                if (blob && blob.size > 1.9 * 1024 * 1024) {
                    // Keep the upload under the server's 2MB limit.
                    context.globalCompositeOperation = 'destination-over';
                    context.fillStyle = '#ffffff';
                    context.fillRect(0, 0, canvas.width, canvas.height);
                    isPng = false;
                    canvas.toBlob(finish, 'image/jpeg', 0.85);

                    return;
                }

                finish(blob);
            }, isPng ? 'image/png' : 'image/jpeg', 0.92);
        });
    })();
</script>
