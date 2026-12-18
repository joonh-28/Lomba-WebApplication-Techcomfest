@extends('layouts.foodcourt')

@section('title', 'Food Court Information - Admin Food Court')
@section('page-title', 'Food Court Information')
@section('breadcrumb', 'Food court information')
@section('search-placeholder', 'Search settings...')

@php
    $openTimeValue = old('open_time', $foodcourt->open_time ? substr((string) $foodcourt->open_time, 0, 5) : '');
    $closeTimeValue = old('close_time', $foodcourt->close_time ? substr((string) $foodcourt->close_time, 0, 5) : '');
    $previewName = old('name', $foodcourt->name);
    $previewLocation = old('location', $foodcourt->location);
@endphp

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Food Court Information</h2>
        <p>Manage how {{ $foodcourt->name }} appears to customers and keep its operating details accurate.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" target="_blank" rel="noopener" class="sa-btn sa-btn-secondary">
            <x-foodcourt.icon name="Food-Court" :size="18" />
            View public page
        </a>
    </div>
</div>

<div class="fc-settings-layout">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Food Court Details</h3>
                <p class="sa-card-subtitle">Cover photo, location, service hours, and table capacity.</p>
            </div>
        </div>

        <div class="sa-card-body">
            <form action="{{ route('owner.foodcourt.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <section class="fc-form-section" style="margin-top: 0; padding-top: 0; border-top: none;">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-foodcourt.icon name="photo" :size="19" />
                        </span>
                        <div>
                            <h3>Cover Photo</h3>
                            <p>Shown on the food court overview and public page.</p>
                        </div>
                    </div>

                    @include('partials.image-cropper', [
                        'cropperId' => 'bannerImageCropper',
                        'inputId' => 'banner_image',
                        'inputName' => 'banner_image',
                        'imageUrl' => ($foodcourt->banner_image_original ?: $foodcourt->banner_image) ? Storage::disk('uploads')->url(($foodcourt->banner_image_original ?: $foodcourt->banner_image)) : null,
                        'alt' => $foodcourt->name . ' cover photo',
                        'aspect' => '4 / 3',
                        'maxWidth' => 1200,
                        'filePrefix' => 'foodcourt-banner',
                        'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                        'required' => false,
                        'cropZoom' => $foodcourt->banner_image_crop_zoom ?? 100,
                        'cropX' => $foodcourt->banner_image_crop_x ?? 50,
                        'cropY' => $foodcourt->banner_image_crop_y ?? 50,
                    ])
                    <small style="color: var(--text-secondary);">Max 4MB, formats: JPG, PNG, GIF, WEBP. The cropped image is saved when you click Save Changes.</small>
                    @error('banner_image')
                        <span class="fc-field-error" style="margin-top: 6px;">{{ $message }}</span>
                    @enderror
                </section>

                <section class="fc-form-section">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-foodcourt.icon name="Food-Court" :size="19" />
                        </span>
                        <div>
                            <h3>Basic Information</h3>
                            <p>Tell customers who you are and where to find you.</p>
                        </div>
                    </div>

                    <div class="fc-form-grid">
                        <div class="sa-field">
                            <label for="fcName">Food Court Name <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="Food-Court" :size="17" />
                                <input
                                    type="text"
                                    id="fcName"
                                    name="name"
                                    class="sa-input"
                                    value="{{ old('name', $foodcourt->name) }}"
                                    placeholder="e.g., Food Court Jakarta"
                                    required
                                >
                            </div>
                            @error('name')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcLocationInput">City / Area <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="Location" :size="17" />
                                <input
                                    type="text"
                                    id="fcLocationInput"
                                    name="location"
                                    class="sa-input"
                                    value="{{ old('location', $foodcourt->location) }}"
                                    placeholder="e.g., Jakarta"
                                    required
                                >
                            </div>
                            @error('location')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="sa-field" style="margin-top: 16px;">
                        <label for="fcAddress">Full Address</label>
                        <div class="fc-input-icon">
                            <x-foodcourt.icon name="Location" :size="17" />
                            <input
                                type="text"
                                id="fcAddress"
                                name="address"
                                class="sa-input"
                                value="{{ old('address', $foodcourt->address) }}"
                                placeholder="Street, building, floor, and area"
                            >
                        </div>
                        @error('address')
                            <span class="fc-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sa-field" style="margin-top: 16px;">
                        <label for="fcDescription">Description</label>
                        <textarea
                            id="fcDescription"
                            name="description"
                            class="sa-textarea fc-textarea-sm"
                            placeholder="Short description shown to customers..."
                        >{{ old('description', $foodcourt->description) }}</textarea>
                        @error('description')
                            <span class="fc-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </section>

                <section class="fc-form-section">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-foodcourt.icon name="Time" :size="19" />
                        </span>
                        <div>
                            <h3>Operations &amp; Capacity</h3>
                            <p>Set daily service hours and the number of QR tables.</p>
                        </div>
                    </div>

                    <div class="fc-form-grid fc-grid-3">
                        <div class="sa-field">
                            <label for="fcOpenTime">Opening Time</label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="Time" :size="17" />
                                <input type="time" id="fcOpenTime" name="open_time" class="sa-input" value="{{ $openTimeValue }}">
                            </div>
                            @error('open_time')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcCloseTime">Closing Time</label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="Time" :size="17" />
                                <input type="time" id="fcCloseTime" name="close_time" class="sa-input" value="{{ $closeTimeValue }}">
                            </div>
                            @error('close_time')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcTotalTables">Total Tables</label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="Table" :size="17" />
                                <input
                                    type="number"
                                    id="fcTotalTables"
                                    name="total_tables"
                                    class="sa-input"
                                    value="{{ old('total_tables', $foodcourt->total_tables ?? 0) }}"
                                    min="0"
                                    max="100000"
                                    inputmode="numeric"
                                >
                            </div>
                            @error('total_tables')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <label class="sa-checkbox-row fc-active-check" for="fcIsActive">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            id="fcIsActive"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $foodcourt->is_active ?? true))
                        >
                        Show this food court as open and active for customers
                    </label>
                </section>

                <div class="sa-form-actions">
                    <button type="submit" class="sa-btn sa-btn-primary">
                        <x-foodcourt.icon name="edit" :size="17" />
                        Save Changes
                    </button>
                    <a href="{{ route('owner.overview') }}" class="sa-btn sa-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="fc-stack">
        <div class="sa-card fc-preview-card">
            <div class="sa-card-header">
                <div>
                    <h3 class="sa-card-title">Live Preview</h3>
                    <p class="sa-card-subtitle">How your food court card is presented.</p>
                </div>
            </div>

            <div class="sa-card-body">
                <div class="fc-preview-media" id="fcBannerCardPreview">
                    @if($foodcourt->banner_image)
                        <img src="{{ Storage::disk('uploads')->url($foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}">
                    @else
                        <x-foodcourt.icon name="photo" :size="34" />
                    @endif
                </div>

                <div class="fc-preview-copy">
                    <span class="fc-status-pill {{ $foodcourt->is_active ? 'is-active' : 'is-inactive' }}">
                        {{ $foodcourt->is_active ? 'Open' : 'Closed' }}
                    </span>
                    <strong id="fcPreviewName" style="margin-top: 9px;">{{ $previewName }}</strong>
                    <p id="fcPreviewLocation">{{ $previewLocation }}</p>
                </div>

                <div class="fc-preview-meta">
                    <span>
                        <x-foodcourt.icon name="Time" :size="14" />
                        {{ $openTimeValue && $closeTimeValue ? $openTimeValue . ' – ' . $closeTimeValue . ' daily' : 'Operating hours not set' }}
                    </span>
                    <span>
                        <x-foodcourt.icon name="Table" :size="14" />
                        {{ number_format((int) old('total_tables', $foodcourt->total_tables ?? 0)) }} table(s)
                    </span>
                    <span>
                        <x-foodcourt.icon name="Location" :size="14" />
                        {{ $foodcourt->address ?: 'Address not set' }}
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const nameInput = document.getElementById('fcName');
        const locationInput = document.getElementById('fcLocationInput');
        const previewName = document.getElementById('fcPreviewName');
        const previewLocation = document.getElementById('fcPreviewLocation');

        nameInput?.addEventListener('input', () => {
            if (previewName) {
                previewName.textContent = nameInput.value || 'Food Court Name';
            }
        });

        locationInput?.addEventListener('input', () => {
            if (previewLocation) {
                previewLocation.textContent = locationInput.value || 'City / Area';
            }
        });
    })();
</script>
@endpush
