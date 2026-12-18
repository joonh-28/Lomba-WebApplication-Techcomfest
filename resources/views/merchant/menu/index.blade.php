@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Menu Management')
@section('page-title', 'Menu management')
@section('breadcrumb', 'Menu')

@section('content')
<div class="sa-card" style="margin-bottom: 24px;">
    <div class="sa-control-bar">
        <form method="GET" action="{{ route('merchant.menu.index') }}" class="sa-control-bar" style="flex: 1; padding: 0;">
            <div class="sa-field sa-control-grow">
                <label for="menuSearch">Search menu</label>
                <div class="sa-search" style="width: 100%; background: var(--sa-surface); border: 1px solid var(--sa-border);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <input type="search" id="menuSearch" name="q" value="{{ $search }}" placeholder="Search menu name or description..." autocomplete="off" style="width: 100%; padding-left: 0;">
                </div>
            </div>

            <div class="sa-field sa-control-select">
                <label for="menuCategory">Category</label>
                <select id="menuCategory" name="category" class="sa-select" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    @foreach($categories as $option)
                        <option value="{{ $option }}" {{ $category === $option ? 'selected' : '' }}>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="sa-control-actions">
            <button type="button" class="sa-btn sa-btn-primary" id="openMenuModal">
                <x-icon name="Menu-List" :size="18" />
                + Add New Menu
            </button>
        </div>
    </div>
</div>

<div class="sa-card">
    <div class="sa-card-header">
        <div>
            <h2 class="sa-card-title">Menu Items</h2>
            <p class="sa-card-subtitle">{{ $menuItems->count() }} menu {{ $menuItems->count() === 1 ? 'item' : 'items' }} in your catalog.</p>
        </div>
    </div>
    <div class="sa-card-body is-flush">
        @if($menuItems->count() > 0)
        <div class="fc-menu-grid" style="padding: 24px;">
            @foreach($menuItems as $item)
            <div class="fc-menu-card">
                <div class="fc-menu-image">
                    @if($item->image)
                        <img src="{{ Storage::disk('uploads')->url($item->image) }}" alt="{{ $item->name }}" loading="lazy">
                    @else
                        <x-icon name="photo" :size="48" class="sa-photo-icon" />
                    @endif

                    @if($item->is_bestseller)
                        <span class="sa-badge sa-badge-order-new" style="position: absolute; top: 12px; right: 12px;">
                            <x-icon name="Star" :size="12" style="margin-right: 4px;" />
                            Bestseller
                        </span>
                    @endif
                </div>

                <div class="fc-menu-content">
                    <div class="fc-menu-header">
                        <div class="fc-menu-title">{{ $item->name }}</div>
                        <span class="fc-menu-category category-{{ strtolower($item->category ?? 'makanan') }}">
                            {{ ucfirst($item->category ?? 'makanan') }}
                        </span>
                    </div>

                    @if($item->description)
                        <p class="fc-menu-desc">{{ $item->description }}</p>
                    @endif

                    <div class="fc-menu-footer">
                        <span class="fc-menu-price">
                            <x-icon name="Income" :size="14" style="margin-right: 5px; vertical-align: -2px;" />
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </span>
                        <label class="sa-switch-wrap">
                            <input
                                type="checkbox"
                                class="sa-switch-input"
                                data-url="{{ route('merchant.menu.toggle-availability', $item->id) }}"
                                {{ $item->is_available ? 'checked' : '' }}
                                aria-label="{{ $item->is_available ? 'Mark as sold out' : 'Mark as available' }} {{ $item->name }}"
                            >
                            <span class="sa-switch" aria-hidden="true"></span>
                            <span class="sa-switch-text-on">Available</span>
                            <span class="sa-switch-text-off">Sold Out</span>
                        </label>
                    </div>

                    <div class="fc-menu-actions" style="margin-top: 12px; justify-content: flex-end;">
                        <button
                            type="button"
                            class="fc-menu-action-btn"
                            aria-label="Edit {{ $item->name }}"
                            data-menu-edit
                            data-menu-id="{{ $item->id }}"
                            data-update-url="{{ route('merchant.menu.update', $item->id) }}"
                            data-name="{{ $item->name }}"
                            data-description="{{ $item->description }}"
                            data-category="{{ $item->category }}"
                            data-price="{{ $item->price }}"
                            data-available="{{ $item->is_available ? '1' : '0' }}"
                            data-image="{{ $item->image ? Storage::disk('uploads')->url($item->image) : '' }}"
                        >
                            <x-icon name="edit" :size="18" />
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-icon name="Menu-List" :size="26" />
            </span>
            <strong>No menu items found</strong>
            <p>{{ $search !== '' || $category !== '' ? 'Try a different search term or category.' : 'Add your first menu item to start selling.' }}</p>
        </div>
        @endif
    </div>
</div>

<div class="sa-modal" id="menuModal" role="dialog" aria-modal="true" aria-labelledby="menuModalTitle" aria-hidden="true">
    <div class="sa-modal-dialog">
        <div class="sa-modal-head">
            <h2 class="sa-modal-title" id="menuModalTitle">Add New Menu</h2>
            <button type="button" class="sa-modal-close" data-menu-close aria-label="Close menu form">
                <x-icon name="Back-Button" :size="18" />
            </button>
        </div>

        <form id="menuForm" action="{{ route('merchant.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="menuMethod" value="POST">

            <div class="sa-modal-body">
                @if($errors->any())
                <div class="sa-alert sa-alert-error" role="alert" style="margin-bottom: 18px;">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="sa-field">
                    <label for="menuImage">Menu Photo</label>
                    <div class="sa-photo-field">
                        <span class="sa-photo-preview">
                            <x-icon name="photo" :size="28" id="menuPhotoPlaceholder" />
                            <img id="menuPhotoPreview" alt="Menu photo preview" hidden>
                        </span>
                        <div class="sa-photo-field-body">
                            <input type="file" id="menuImage" name="image" accept="image/*" class="sa-file-input">
                            <span class="sa-hint">JPG, PNG, or GIF up to 2MB.</span>
                        </div>
                    </div>
                </div>

                <div class="sa-field">
                    <label for="menuName">Menu Name <span style="color: var(--sa-danger);">*</span></label>
                    <input type="text" id="menuName" name="name" required class="sa-input" value="{{ old('name') }}" placeholder="e.g., Nasi Goreng">
                </div>

                <div class="sa-field">
                    <label for="menuDescription">Description</label>
                    <textarea id="menuDescription" name="description" class="sa-textarea" rows="3" placeholder="Describe the menu item...">{{ old('description') }}</textarea>
                </div>

                <div class="sa-form-grid">
                    <div class="sa-field">
                        <label for="menuCategoryField">Category <span style="color: var(--sa-danger);">*</span></label>
                        <select id="menuCategoryField" name="category" required class="sa-select">
                            @foreach($categories as $option)
                                <option value="{{ $option }}" {{ old('category') === $option ? 'selected' : '' }}>{{ ucfirst($option) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sa-field">
                        <label for="menuPrice">Price (Rp) <span style="color: var(--sa-danger);">*</span></label>
                        <div style="position: relative;">
                            <x-icon name="Income" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                            <input type="number" id="menuPrice" name="price" min="0" step="0.01" required class="sa-input" value="{{ old('price') }}" placeholder="0" style="padding-left: 40px;">
                        </div>
                    </div>
                </div>

                <div class="sa-field">
                    <label class="sa-switch-wrap">
                        <input type="hidden" name="is_available" value="0">
                        <input type="checkbox" class="sa-switch-input" id="menuAvailable" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                        <span class="sa-switch" aria-hidden="true"></span>
                        <span class="sa-switch-text-on">Available</span>
                        <span class="sa-switch-text-off">Sold Out</span>
                    </label>
                </div>
            </div>

            <div class="sa-modal-foot">
                <button type="button" class="sa-btn sa-btn-secondary" data-menu-close style="background: var(--sa-bg); border-color: var(--sa-border); color: var(--sa-text);">Cancel</button>
                <button type="submit" class="sa-btn sa-btn-primary">
                    <x-icon name="Save" :size="17" />
                    Save Menu
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const modal = document.getElementById('menuModal');
        const form = document.getElementById('menuForm');
        const methodInput = document.getElementById('menuMethod');
        const title = document.getElementById('menuModalTitle');
        const nameInput = document.getElementById('menuName');
        const descriptionInput = document.getElementById('menuDescription');
        const categoryInput = document.getElementById('menuCategoryField');
        const priceInput = document.getElementById('menuPrice');
        const availableInput = document.getElementById('menuAvailable');
        const imageInput = document.getElementById('menuImage');
        const photoPreview = document.getElementById('menuPhotoPreview');
        const photoPlaceholder = document.getElementById('menuPhotoPlaceholder');
        const storeUrl = @json(route('merchant.menu.store'));
        let previewUrl = null;

        const showPreview = (src) => {
            if (src) {
                photoPreview.src = src;
                photoPreview.hidden = false;
                photoPlaceholder.hidden = true;
            } else {
                photoPreview.removeAttribute('src');
                photoPreview.hidden = true;
                photoPlaceholder.hidden = false;
            }
        };

        const openModal = (mode, data = {}) => {
            form.reset();
            methodInput.value = mode === 'edit' ? 'PUT' : 'POST';
            form.action = mode === 'edit' ? data.updateUrl : storeUrl;
            title.textContent = mode === 'edit' ? 'Edit Menu' : 'Add New Menu';

            nameInput.value = data.name || '';
            descriptionInput.value = data.description || '';
            categoryInput.value = data.category || 'makanan';
            priceInput.value = data.price || '';
            availableInput.checked = data.available === undefined ? true : data.available === '1' || data.available === true;

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            showPreview(data.image);
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            window.setTimeout(() => nameInput.focus(), 40);
        };

        const closeModal = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        document.getElementById('openMenuModal').addEventListener('click', () => openModal('add'));

        document.querySelectorAll('[data-menu-edit]').forEach((button) => {
            button.addEventListener('click', () => {
                openModal('edit', {
                    updateUrl: button.dataset.updateUrl,
                    name: button.dataset.name,
                    description: button.dataset.description,
                    category: button.dataset.category,
                    price: button.dataset.price,
                    available: button.dataset.available,
                    image: button.dataset.image,
                });
            });
        });

        document.querySelectorAll('[data-menu-close]').forEach((button) => {
            button.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];

            if (!file) {
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            showPreview(previewUrl);
        });

        @if($errors->any() && request()->query('edit'))
        const editErrorId = @json(request()->query('edit'));
        const editErrorButton = document.querySelector(`[data-menu-id="${editErrorId}"]`);

        openModal('edit', {
            updateUrl: editErrorButton
                ? editErrorButton.dataset.updateUrl
                : @json(route('merchant.menu.update', request()->query('edit'))),
            name: @json(old('name', '')),
            description: @json(old('description', '')),
            category: @json(old('category', 'makanan')),
            price: @json(old('price', '')),
            available: @json(old('is_available', '1')),
            image: editErrorButton ? editErrorButton.dataset.image : null,
        });
        @elseif($errors->any())
        openModal('add', {
            name: @json(old('name')),
            description: @json(old('description')),
            category: @json(old('category', 'makanan')),
            price: @json(old('price')),
            available: @json(old('is_available', '1')),
        });
        @endif

        @if(request()->boolean('create') && ! $errors->any())
        openModal('add');
        @endif

        @if(request()->query('edit') && ! $errors->any())
        const editId = @json(request()->query('edit'));
        const editButton = document.querySelector(`[data-menu-id="${editId}"]`);

        if (editButton) {
            editButton.click();
        }
        @endif

        document.querySelectorAll('.sa-switch-input[data-url]').forEach((toggle) => {
            toggle.addEventListener('change', async () => {
                const url = toggle.dataset.url;
                const isOn = toggle.checked;

                try {
                    const response = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ is_available: isOn })
                    });

                    if (!response.ok) {
                        throw new Error('Failed to update availability');
                    }
                } catch (error) {
                    toggle.checked = !isOn;
                    alert('Failed to update availability. Please try again.');
                }
            });
        });
    })();
</script>
@endpush
@endsection
