@extends('layouts.foodcourt')

@section('title', 'Food Stall Management - Admin Food Court')
@section('page-title', 'Food Stall Management')
@section('breadcrumb', 'Food stall management')
@section('search-placeholder', 'Search food stalls...')

@php
    $statusUrl = fn (string $value) => route('owner.merchants.index', $value === 'all'
        ? array_filter($filterBase, fn ($key) => $key !== 'status', ARRAY_FILTER_USE_KEY)
        : array_merge($filterBase, ['status' => $value]));

    $isEditing = $drawerMode === 'edit' && $editStall;
    $drawerStall = $isEditing ? $editStall : null;
    $drawerManager = $drawerStall?->users->sortBy('id')->first();
@endphp

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Food Stall Management</h2>
        <p>Add, update, and monitor all food stalls operating inside {{ $foodcourt->name }}.</p>
    </div>
</div>

<div class="fc-summary">
    <x-foodcourt.stat-card
        label="Total Food Stalls"
        :value="number_format($summary['stalls'])"
        icon="Restaurant"
        tone="primary"
        meta="Registered in this food court"
    />

    <x-foodcourt.stat-card
        label="Active Food Stalls"
        :value="number_format($summary['active_stalls'])"
        icon="Restaurant"
        tone="accent"
        :meta="number_format($summary['stalls'] - $summary['active_stalls']) . ' inactive stall(s)'"
    />

    <x-foodcourt.stat-card
        label="Menu Items"
        :value="number_format($summary['menu_items'])"
        icon="Menu-List"
        tone="primary"
        meta="Across all tenant menus"
    />

    <x-foodcourt.stat-card
        label="Stall Orders Today"
        :value="number_format($summary['orders_today'])"
        icon="Order-List"
        tone="accent"
        meta="Across all food stalls"
    />
</div>

<div class="sa-card fc-filter-card">
    <form method="GET" action="{{ route('owner.merchants.index') }}" class="fc-filter-form" id="fcStallFilterForm">
        @if($status !== 'all')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif

        <div class="fc-filter-field">
            <label for="fcStallSearch">Search food stall</label>
            <div class="fc-input-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <circle cx="11" cy="11" r="7" />
                    <path d="M21 21l-4.35 -4.35" />
                </svg>
                <input
                    type="search"
                    id="fcStallSearch"
                    name="q"
                    value="{{ $search }}"
                    class="sa-input"
                    placeholder="Stall name or description..."
                    autocomplete="off"
                >
            </div>
        </div>

        <div class="fc-status-pills" aria-label="Filter by status">
            <span class="fc-filter-label">Status</span>
            <a href="{{ $statusUrl('all') }}" class="fc-pill {{ $status === 'all' ? 'is-active' : '' }}" data-status="all">All</a>
            <a href="{{ $statusUrl('active') }}" class="fc-pill {{ $status === 'active' ? 'is-active' : '' }}" data-status="active">Active</a>
            <a href="{{ $statusUrl('inactive') }}" class="fc-pill {{ $status === 'inactive' ? 'is-active' : '' }}" data-status="inactive">Inactive</a>
        </div>

        <div class="fc-filter-actions">
            <a href="{{ route('owner.merchants.index', ['create' => 1]) }}" class="sa-btn sa-btn-primary">
                <x-foodcourt.icon name="Restaurant" :size="17" />
                + Add New Food Stall
            </a>
        </div>
    </form>
</div>

<div class="sa-card fc-table-card">
    <div class="sa-card-header">
        <div>
            <h3 class="sa-card-title">Food Stalls</h3>
            <p class="sa-card-subtitle">Stall identity, menu size, daily orders, and operating status.</p>
        </div>
        <span class="fc-result-chip">
            <x-foodcourt.icon name="Restaurant" :size="14" />
            <span id="fcStallResultCount">{{ $stalls->count() }} result{{ $stalls->count() === 1 ? '' : 's' }}</span>
        </span>
    </div>

    @if($stalls->count() > 0)
        <div class="sa-table-wrap" id="fcStallTableWrap">
            <table class="sa-table fc-table">
                <thead>
                    <tr>
                        <th>Stall Name &amp; Photo</th>
                        <th>Description</th>
                        <th>Menu Items</th>
                        <th>Today's Orders</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="fcStallTableBody">
                    @foreach($stalls as $stall)
                        @php
                            $manager = $stall->users->sortBy('id')->first();
                            $todayOrders = (int) $todayOrdersByMerchant->get($stall->id, 0);
                        @endphp

                        <tr data-search-item data-search-text="{{ \Illuminate\Support\Str::lower($stall->name . ' ' . $stall->description) }}">
                            <td>
                                <div class="fc-info">
                                    <span class="fc-thumb">
                                        @if($stall->logo)
                                            <img src="{{ Storage::disk('uploads')->url($stall->logo) }}" alt="{{ $stall->name }}" style="object-position: {{ $stall->logo_position ?? '50% 50%' }};">
                                        @else
                                            <x-foodcourt.icon name="photo" :size="22" />
                                        @endif
                                    </span>
                                    <span class="fc-info-copy">
                                        <span class="fc-name">{{ $stall->name }}</span>
                                        <span class="fc-code">STL-{{ str_pad((string) $stall->id, 3, '0', STR_PAD_LEFT) }}</span>
                                        <span class="fc-meta-sub">
                                            <x-foodcourt.icon name="Administrator" :size="12" />
                                            {{ $manager?->name ?? 'No manager account' }}
                                        </span>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="fc-meta-sub" style="max-width: 250px; white-space: normal; line-height: 1.45;">
                                    {{ $stall->description ?: 'No description added.' }}
                                </span>
                            </td>

                            <td>
                                <span class="fc-cap-badge">
                                    <x-foodcourt.icon name="Menu-List" :size="14" />
                                    {{ number_format($stall->menu_items_count) }} menu item{{ $stall->menu_items_count === 1 ? '' : 's' }}
                                </span>
                            </td>

                            <td>
                                <span class="fc-meta">
                                    <x-foodcourt.icon name="Order-List" :size="15" />
                                    {{ number_format($todayOrders) }} order{{ $todayOrders === 1 ? '' : 's' }}
                                </span>
                            </td>

                            <td>
                                <div class="fc-status-cell">
                                    <form action="{{ route('owner.merchants.toggle', $stall->id) }}" method="POST" class="fc-status-toggle">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="sa-switch {{ $stall->is_active ? 'is-on' : '' }}"
                                            title="{{ $stall->is_active ? 'Deactivate food stall' : 'Activate food stall' }}"
                                            aria-label="{{ $stall->is_active ? 'Deactivate' : 'Activate' }} {{ $stall->name }}"
                                            aria-pressed="{{ $stall->is_active ? 'true' : 'false' }}"
                                        ></button>
                                    </form>
                                    <span class="fc-status-pill {{ $stall->is_active ? 'is-active' : 'is-inactive' }}">
                                        {{ $stall->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="sa-row-actions fc-actions">
                                    <a
                                        href="{{ route('owner.merchants.index', array_merge($filterBase, ['edit' => $stall->id])) }}"
                                        class="sa-btn sa-btn-secondary sa-btn-icon sa-btn-sm"
                                        title="Edit {{ $stall->name }}"
                                        aria-label="Edit {{ $stall->name }}"
                                    >
                                        <x-foodcourt.icon name="edit" :size="16" />
                                    </a>

                                    <form action="{{ route('owner.merchants.destroy', $stall->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this food stall? All related menu and order data will be deleted.')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="sa-btn sa-btn-danger sa-btn-icon sa-btn-sm"
                                            title="Delete {{ $stall->name }}"
                                            aria-label="Delete {{ $stall->name }}"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 7l16 0" />
                                                <path d="M10 11l0 6" />
                                                <path d="M14 11l0 6" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sa-empty" id="fcStallNoResults" hidden>
            <span class="sa-empty-icon">
                <x-foodcourt.icon name="Restaurant" :size="26" />
            </span>
            <strong>No food stalls found</strong>
            <p>No food stalls match your search. Try a different keyword.</p>
        </div>
    @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-foodcourt.icon name="Restaurant" :size="26" />
            </span>
            <strong>No food stalls found</strong>
            <p>Try adjusting your search or status filter, or add a new food stall.</p>
            <div style="margin-top: 16px;">
                <a href="{{ route('owner.merchants.index', ['create' => 1]) }}" class="sa-btn sa-btn-primary">
                    <x-foodcourt.icon name="Restaurant" :size="18" />
                    + Add New Food Stall
                </a>
            </div>
        </div>
    @endif
</div>

@if($drawerMode)
    <div class="fc-drawer-overlay is-open" id="fcDrawerOverlay" data-close-url="{{ $closeDrawerUrl }}"></div>

    <aside class="fc-drawer is-open" id="fcDrawer" role="dialog" aria-modal="true" aria-labelledby="fcDrawerTitle">
        <form
            action="{{ $isEditing ? route('owner.merchants.update', $drawerStall->id) : route('owner.merchants.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="fc-drawer-form"
        >
            @csrf
            @if($isEditing)
                @method('PUT')
            @endif

            <input type="hidden" name="form_context" value="{{ $isEditing ? 'edit' : 'create' }}">
            @if($isEditing)
                <input type="hidden" name="merchant_id" value="{{ $drawerStall->id }}">
            @endif

            <header class="fc-drawer-head">
                <a href="{{ $closeDrawerUrl }}" class="sa-btn sa-btn-secondary sa-btn-icon sa-btn-sm" aria-label="Back to food stalls">
                    <x-foodcourt.icon name="Back-Button" :size="17" />
                </a>

                <div class="fc-drawer-title">
                    <h2 id="fcDrawerTitle">{{ $isEditing ? 'Edit Food Stall' : 'Add New Food Stall' }}</h2>
                    <p>{{ $isEditing ? 'Update the stall manager account.' : 'Register a new tenant and its manager login account.' }}</p>
                </div>

                <a href="{{ $closeDrawerUrl }}" class="fc-drawer-close" aria-label="Close panel">&times;</a>
            </header>

            <div class="fc-drawer-body">
                @if(! $isEditing)
                    <section class="fc-form-section">
                        <div class="fc-section-title">
                            <span class="fc-section-icon">
                                <x-foodcourt.icon name="photo" :size="19" />
                            </span>
                            <div>
                                <h3>Stall Identity &amp; Photo</h3>
                                <p>Use a clear stall name and an appetizing thumbnail for customers.</p>
                            </div>
                        </div>

                        <label class="fc-upload" for="fcLogoInput">
                            <span class="fc-upload-preview" id="fcLogoPreview">
                                <x-foodcourt.icon name="photo" :size="28" />
                            </span>
                            <span class="fc-upload-copy">
                                <strong>Upload stall photo</strong>
                                <small>JPG, PNG, GIF, or WEBP. Maximum 2MB. Recommended square or landscape image.</small>
                            </span>
                            <input type="file" id="fcLogoInput" name="logo" accept="image/*" hidden>
                        </label>

                        <div class="fc-form-grid" style="margin-top: 18px;">
                            <div class="sa-field">
                                <label for="fcStallName">Stall Name <span class="fc-required">*</span></label>
                                <div class="fc-input-icon">
                                    <x-foodcourt.icon name="Restaurant" :size="17" />
                                    <input
                                        type="text"
                                        id="fcStallName"
                                        name="name"
                                        class="sa-input"
                                        value="{{ old('name', $drawerStall?->name) }}"
                                        placeholder="e.g., KFC"
                                        required
                                    >
                                </div>
                                @error('name')
                                    <span class="fc-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sa-field">
                                <label for="fcStallDescription">Description</label>
                                <textarea
                                    id="fcStallDescription"
                                    name="description"
                                    class="sa-textarea fc-textarea-sm"
                                    placeholder="Short description of the stall's menu or specialty..."
                                >{{ old('description', $drawerStall?->description) }}</textarea>
                                @error('description')
                                    <span class="fc-field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <label class="sa-checkbox-row fc-active-check" for="fcStallActive">
                            <input type="hidden" name="is_active" value="0">
                            <input
                                type="checkbox"
                                id="fcStallActive"
                                name="is_active"
                                value="1"
                                @checked(old('is_active', $drawerStall?->is_active ?? true))
                            >
                            Show this food stall as active and open for orders
                        </label>
                    </section>
                @endif

                <section class="fc-form-section">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-foodcourt.icon name="Administrator" :size="19" />
                        </span>
                        <div>
                            <h3>Stall Manager Account</h3>
                            <p>The manager can sign in to manage this stall's menu and orders.</p>
                        </div>
                    </div>

                    <div class="fc-form-grid">
                        <div class="sa-field">
                            <label for="fcManagerName">Manager Name <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="User-Account" :size="17" />
                                <input
                                    type="text"
                                    id="fcManagerName"
                                    name="user_name"
                                    class="sa-input"
                                    value="{{ old('user_name', $drawerManager?->name) }}"
                                    placeholder="Full name"
                                    required
                                >
                            </div>
                            @error('user_name')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcManagerEmail">Manager Email <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-foodcourt.icon name="Email" :size="17" />
                                <input
                                    type="email"
                                    id="fcManagerEmail"
                                    name="user_email"
                                    class="sa-input"
                                    value="{{ old('user_email', $drawerManager?->email) }}"
                                    placeholder="manager@stall.com"
                                    required
                                >
                            </div>
                            @error('user_email')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="sa-field" style="margin-top: 16px;">
                        <label for="fcManagerPassword">
                            {{ $isEditing ? 'New Password' : 'Initial Password' }}
                            @if(! $isEditing || ! $drawerManager)
                                <span class="fc-required">*</span>
                            @endif
                        </label>
                        <div class="fc-input-icon">
                            <x-foodcourt.icon name="Password" :size="17" />
                            <input
                                type="password"
                                id="fcManagerPassword"
                                name="user_password"
                                class="sa-input"
                                placeholder="{{ $isEditing ? 'Leave blank to keep the current password' : 'Minimum 8 characters' }}"
                                minlength="8"
                                autocomplete="new-password"
                                @required(! $isEditing || ! $drawerManager)
                            >
                        </div>
                        <span class="sa-hint">
                            {{ $isEditing ? 'Leave this blank if the current password should remain unchanged.' : 'Minimum 8 characters. Share this securely with the stall manager.' }}
                        </span>
                        @error('user_password')
                            <span class="fc-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </section>
            </div>

            <footer class="fc-drawer-footer">
                <a href="{{ $closeDrawerUrl }}" class="sa-btn fc-btn-cancel">Cancel</a>
                <button type="submit" class="sa-btn sa-btn-primary">
                    <x-foodcourt.icon name="Restaurant" :size="17" />
                    {{ $isEditing ? 'Save Manager Account' : 'Save Food Stall' }}
                </button>
            </footer>
        </form>
    </aside>
@endif
@endsection

@push('scripts')
<script>
    (() => {
        const filterForm = document.getElementById('fcStallFilterForm');
        const searchInput = document.getElementById('fcStallSearch');
        const tableWrap = document.getElementById('fcStallTableWrap');
        const noResults = document.getElementById('fcStallNoResults');
        const resultCount = document.getElementById('fcStallResultCount');
        const rows = Array.from(document.querySelectorAll('#fcStallTableBody tr[data-search-item]'));
        const statusLinks = Array.from(document.querySelectorAll('.fc-status-pills .fc-pill[data-status]'));
        const baseUrl = @json(route('owner.merchants.index'));

        if (!filterForm || !searchInput) {
            return;
        }

        filterForm.addEventListener('submit', (event) => {
            event.preventDefault();
        });

        const filterStalls = () => {
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach((row) => {
                const haystack = (row.dataset.searchText || row.textContent).toLowerCase();
                const matches = query === '' || haystack.includes(query);
                row.hidden = !matches;

                if (matches) {
                    visibleCount++;
                }
            });

            if (resultCount) {
                resultCount.textContent = `${visibleCount} result${visibleCount === 1 ? '' : 's'}`;
            }

            if (tableWrap && noResults) {
                tableWrap.hidden = visibleCount === 0;
                noResults.hidden = visibleCount > 0;
            }

            statusLinks.forEach((link) => {
                const url = new URL(baseUrl, window.location.origin);
                const status = link.dataset.status;

                if (status && status !== 'all') {
                    url.searchParams.set('status', status);
                }

                if (searchInput.value.trim() !== '') {
                    url.searchParams.set('q', searchInput.value.trim());
                }

                link.href = url.toString();
            });
        };

        searchInput.addEventListener('input', filterStalls);
        searchInput.addEventListener('search', filterStalls);

        filterStalls();
    })();

    (() => {
        const drawer = document.getElementById('fcDrawer');
        const overlay = document.getElementById('fcDrawerOverlay');
        const logoInput = document.getElementById('fcLogoInput');
        const logoPreview = document.getElementById('fcLogoPreview');
        const closeUrl = overlay?.dataset.closeUrl;

        if (!drawer) {
            return;
        }

        document.body.classList.add('fc-drawer-open');

        const closeDrawer = () => {
            if (closeUrl) {
                window.location.href = closeUrl;
            }
        };

        overlay?.addEventListener('click', closeDrawer);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDrawer();
            }
        });

        logoInput?.addEventListener('change', () => {
            const file = logoInput.files?.[0];

            if (!file || !logoPreview) {
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', (event) => {
                logoPreview.innerHTML = `<img src="${event.target.result}" alt="Selected stall photo preview">`;
            });
            reader.readAsDataURL(file);
        });

        drawer.querySelector('input:not([type="hidden"]), textarea')?.focus();
    })();
</script>
@endpush
