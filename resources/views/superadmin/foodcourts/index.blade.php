@extends('layouts.superadmin')

@section('title', 'Foodcourts Manage - Superadmin')
@section('page-title', 'Foodcourts Manage')
@section('breadcrumb', 'Foodcourts Manage')
@section('search-placeholder', 'Search food courts...')

@php
    $filterBase = array_filter([
        'q' => $search,
        'location' => $location,
    ], fn ($value) => $value !== '' && $value !== null);

    $statusUrl = fn (string $value) => route('superadmin.foodcourts.index', $value === 'all'
        ? $filterBase
        : array_merge($filterBase, ['status' => $value]));

    $closeDrawerUrl = route('superadmin.foodcourts.index', $filterBase);
    $isEditing = $drawerMode === 'edit' && $editFoodcourt;
    $drawerFoodcourt = $isEditing ? $editFoodcourt : null;
    $drawerAdmin = $drawerFoodcourt?->owners->first();

    $openTimeValue = old('open_time', $drawerFoodcourt?->open_time
        ? substr((string) $drawerFoodcourt->open_time, 0, 5)
        : '');
    $closeTimeValue = old('close_time', $drawerFoodcourt?->close_time
        ? substr((string) $drawerFoodcourt->close_time, 0, 5)
        : '');
@endphp

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Foodcourts Manage</h2>
        <p>Manage registered food court locations, operating hours, food stall capacities, and admin accounts.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('superadmin.foodcourts.create') }}" class="sa-btn sa-btn-primary">
            <x-superadmin.icon name="Food-Court" :size="18" />
            + Add New Food Court
        </a>
    </div>
</div>

<div class="fc-summary">
    <x-superadmin.stat-card
        label="Total Food Courts"
        :value="number_format($summary['foodcourts'])"
        icon="Food-Court"
        tone="primary"
        :meta="$summary['foodcourts'] . ' registered location(s)'"
    />

    <x-superadmin.stat-card
        label="Total Active Food Stalls"
        :value="number_format($summary['active_restaurants'])"
        icon="Restaurant"
        tone="accent"
        meta="Active food stalls across the platform"
    />

    <x-superadmin.stat-card
        label="Total Registered Tables"
        :value="number_format($summary['total_tables'])"
        icon="Table"
        tone="primary"
        meta="Configured table capacity"
    />
</div>

<div class="sa-card fc-filter-card">
    <form method="GET" action="{{ route('superadmin.foodcourts.index') }}" class="fc-filter-form">
        @if($status !== 'all')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif

        <div class="fc-filter-field">
            <label for="fcSearch">Search</label>
            <div class="fc-input-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <circle cx="11" cy="11" r="7" />
                    <path d="M21 21l-4.35 -4.35" />
                </svg>
                <input
                    type="search"
                    id="fcSearch"
                    name="q"
                    value="{{ $search }}"
                    class="sa-input"
                    placeholder="Food court name, city, or admin email..."
                    autocomplete="off"
                >
            </div>
        </div>

        <div class="fc-filter-field">
            <label for="fcLocation">Location</label>
            <div class="fc-input-icon">
                <x-superadmin.icon name="Location" :size="17" />
                <select id="fcLocation" name="location" class="sa-select">
                    <option value="">All locations</option>
                    @foreach($locations as $option)
                        <option value="{{ $option }}" @selected($location === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="fc-filter-actions">
            <button type="submit" class="sa-btn sa-btn-primary">Apply Filters</button>
            <a href="{{ route('superadmin.foodcourts.index') }}" class="sa-btn sa-btn-secondary">Reset</a>
        </div>
    </form>

    <div class="fc-filter-bottom">
        <div class="fc-status-pills" aria-label="Filter by status">
            <span class="fc-filter-label">Status</span>
            <a href="{{ $statusUrl('all') }}" class="fc-pill {{ $status === 'all' ? 'is-active' : '' }}">All</a>
            <a href="{{ $statusUrl('active') }}" class="fc-pill {{ $status === 'active' ? 'is-active' : '' }}">Active</a>
            <a href="{{ $statusUrl('inactive') }}" class="fc-pill {{ $status === 'inactive' ? 'is-active' : '' }}">Inactive</a>
        </div>

        <span class="fc-result-count">{{ $foodcourts->count() }} result{{ $foodcourts->count() === 1 ? '' : 's' }}</span>
    </div>
</div>

<div class="sa-card fc-table-card">
    <div class="sa-card-header">
        <div>
            <h3 class="sa-card-title">Food Court Directory</h3>
            <p class="sa-card-subtitle">Operational details, capacity, admin ownership, and status at a glance.</p>
        </div>
        <span class="fc-result-chip">
            <x-superadmin.icon name="Food-Court" :size="14" />
            {{ $foodcourts->count() }} food court{{ $foodcourts->count() === 1 ? '' : 's' }}
        </span>
    </div>

    @if($foodcourts->count() > 0)
        <div class="sa-table-wrap">
            <table class="sa-table fc-table">
                <thead>
                    <tr>
                        <th>Food Court Info</th>
                        <th>Location</th>
                        <th>Capacity &amp; Food Stalls</th>
                        <th>Operating Hours</th>
                        <th>Food Court Admin</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foodcourts as $foodcourt)
                        @php
                            $admin = $foodcourt->owners->first();
                            $openTime = $foodcourt->open_time ? substr((string) $foodcourt->open_time, 0, 5) : null;
                            $closeTime = $foodcourt->close_time ? substr((string) $foodcourt->close_time, 0, 5) : null;
                            $tableCount = $foodcourt->total_tables;
                        @endphp

                        <tr data-search-item>
                            <td>
                                <div class="fc-info">
                                    <span class="fc-thumb">
                                        @if($foodcourt->banner_image)
                                            <img src="{{ Storage::disk('uploads')->url($foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}">
                                        @else
                                            <x-superadmin.icon name="photo" :size="22" />
                                        @endif
                                    </span>
                                    <span class="fc-info-copy">
                                        <span class="fc-name">{{ $foodcourt->name }}</span>
                                        <span class="fc-code">FC-{{ str_pad((string) $foodcourt->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="fc-meta-stack">
                                    <span class="fc-meta">
                                        <x-superadmin.icon name="Location" :size="15" />
                                        {{ $foodcourt->location }}
                                    </span>
                                    <span class="fc-meta-sub" title="{{ $foodcourt->address }}">
                                        {{ $foodcourt->address ?: 'Address not set' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="fc-capacity">
                                    <span class="fc-cap-badge">
                                        <x-superadmin.icon name="Restaurant" :size="14" />
                                        {{ number_format($foodcourt->merchants_count) }} food stall{{ $foodcourt->merchants_count === 1 ? '' : 's' }}
                                    </span>
                                    <span class="fc-cap-badge">
                                        <x-superadmin.icon name="Table" :size="14" />
                                        {{ number_format($tableCount) }} table{{ $tableCount === 1 ? '' : 's' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="fc-meta-stack">
                                    <span class="fc-meta">
                                        <x-superadmin.icon name="Time" :size="15" />
                                        @if($openTime && $closeTime)
                                            {{ $openTime }} &ndash; {{ $closeTime }}
                                        @else
                                            Hours not set
                                        @endif
                                    </span>
                                    <span class="fc-meta-sub">Daily operating schedule</span>
                                </div>
                            </td>

                            <td>
                                <div class="fc-admin">
                                    <span class="fc-admin-avatar">{{ strtoupper(substr($admin?->name ?? 'U', 0, 1)) }}</span>
                                    <span class="fc-admin-copy">
                                        <span class="fc-meta">
                                            <x-superadmin.icon name="Administrator" :size="14" />
                                            {{ $admin?->name ?? 'Unassigned' }}
                                        </span>
                                        <span class="fc-meta-sub">
                                            <x-superadmin.icon name="Email" :size="13" />
                                            {{ $admin?->email ?? 'No admin account' }}
                                        </span>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="fc-status-cell">
                                    <form action="{{ route('superadmin.foodcourts.toggle', $foodcourt->id) }}" method="POST" class="fc-status-toggle">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="sa-switch {{ $foodcourt->is_active ? 'is-on' : '' }}"
                                            title="{{ $foodcourt->is_active ? 'Deactivate food court' : 'Activate food court' }}"
                                            aria-label="{{ $foodcourt->is_active ? 'Deactivate' : 'Activate' }} {{ $foodcourt->name }}"
                                            aria-pressed="{{ $foodcourt->is_active ? 'true' : 'false' }}"
                                        ></button>
                                    </form>
                                    <span class="fc-status-pill {{ $foodcourt->is_active ? 'is-active' : 'is-inactive' }}">
                                        {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="sa-row-actions fc-actions">
                                    <a
                                        href="{{ route('superadmin.foodcourts.index', array_merge($filterBase, ['edit' => $foodcourt->id])) }}"
                                        class="sa-btn sa-btn-secondary sa-btn-icon sa-btn-sm"
                                        title="Edit {{ $foodcourt->name }}"
                                        aria-label="Edit {{ $foodcourt->name }}"
                                    >
                                        <x-superadmin.icon name="edit" :size="16" />
                                    </a>

                                    <a
                                        href="{{ route('superadmin.foodcourts.edit', $foodcourt->id) }}"
                                        class="sa-btn sa-btn-secondary sa-btn-icon sa-btn-sm"
                                        title="Manage accounts for {{ $foodcourt->name }}"
                                        aria-label="Manage accounts for {{ $foodcourt->name }}"
                                    >
                                        <x-superadmin.icon name="User-Account" :size="16" />
                                    </a>

                                    <form action="{{ route('superadmin.foodcourts.destroy', $foodcourt->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this food court? All related data will be deleted.')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="sa-btn sa-btn-danger sa-btn-icon sa-btn-sm"
                                            title="Delete {{ $foodcourt->name }}"
                                            aria-label="Delete {{ $foodcourt->name }}"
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
    @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-superadmin.icon name="Food-Court" :size="26" />
            </span>
            <strong>No food courts found</strong>
            <p>Try adjusting your search or filters, or register a new food court location.</p>
            <div style="margin-top: 16px;">
                <a href="{{ route('superadmin.foodcourts.create') }}" class="sa-btn sa-btn-primary">
                    <x-superadmin.icon name="Food-Court" :size="18" />
                    + Add New Food Court
                </a>
            </div>
        </div>
    @endif
</div>

@if($drawerMode)
    <div class="fc-drawer-overlay is-open" id="fcDrawerOverlay" data-close-url="{{ $closeDrawerUrl }}"></div>

    <aside class="fc-drawer is-open" id="fcDrawer" role="dialog" aria-modal="true" aria-labelledby="fcDrawerTitle">
        <form
            action="{{ $isEditing ? route('superadmin.foodcourts.update', $drawerFoodcourt->id) : route('superadmin.foodcourts.store') }}"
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
                <input type="hidden" name="foodcourt_id" value="{{ $drawerFoodcourt->id }}">
            @endif

            <header class="fc-drawer-head">
                <a href="{{ $closeDrawerUrl }}" class="sa-btn sa-btn-secondary sa-btn-icon sa-btn-sm" aria-label="Back to food courts">
                    <x-superadmin.icon name="Back-Button" :size="17" />
                </a>

                <div class="fc-drawer-title">
                    <h2 id="fcDrawerTitle">{{ $isEditing ? 'Edit Food Court' : 'Add New Food Court' }}</h2>
                    <p>{{ $isEditing ? 'Update location details, operations, and the assigned admin account.' : 'Register a new location and create its food court admin account.' }}</p>
                </div>

                <a href="{{ $closeDrawerUrl }}" class="fc-drawer-close" aria-label="Close panel">&times;</a>
            </header>

            <div class="fc-drawer-body">
                <section class="fc-form-section">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-superadmin.icon name="photo" :size="19" />
                        </span>
                        <div>
                            <h3>Basic Info &amp; Cover Photo</h3>
                            <p>Give customers a clear identity for this food court.</p>
                        </div>
                    </div>

                    <label class="fc-upload" for="fcBannerInput">
                        <span class="fc-upload-preview" id="fcUploadPreview">
                            @if($isEditing && $drawerFoodcourt->banner_image)
                                <img src="{{ Storage::disk('uploads')->url($drawerFoodcourt->banner_image) }}" alt="{{ $drawerFoodcourt->name }}">
                            @else
                                <x-superadmin.icon name="photo" :size="28" />
                            @endif
                        </span>
                        <span class="fc-upload-copy">
                            <strong>Upload cover photo</strong>
                            <small>JPG, PNG, or WEBP. Maximum 4MB. Recommended 1200 &times; 400px.</small>
                        </span>
                        <input type="file" id="fcBannerInput" name="banner_image" accept="image/*" hidden>
                    </label>

                    <div class="fc-form-grid" style="margin-top: 18px;">
                        <div class="sa-field">
                            <label for="fcName">Food Court Name <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Food-Court" :size="17" />
                                <input
                                    type="text"
                                    id="fcName"
                                    name="name"
                                    class="sa-input"
                                    value="{{ old('name', $drawerFoodcourt?->name) }}"
                                    placeholder="e.g., Food Court Jakarta"
                                    required
                                >
                            </div>
                            @error('name')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcDescription">Description</label>
                            <textarea
                                id="fcDescription"
                                name="description"
                                class="sa-textarea fc-textarea-sm"
                                placeholder="Short description shown to customers..."
                            >{{ old('description', $drawerFoodcourt?->description) }}</textarea>
                            @error('description')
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
                            @checked(old('is_active', $drawerFoodcourt?->is_active ?? true))
                        >
                        Show this food court as active on the platform
                    </label>
                </section>

                <section class="fc-form-section">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-superadmin.icon name="Location" :size="19" />
                        </span>
                        <div>
                            <h3>Location &amp; Operations</h3>
                            <p>Set the service area, address, operating hours, and table capacity.</p>
                        </div>
                    </div>

                    <div class="fc-form-grid">
                        <div class="sa-field">
                            <label for="fcLocationInput">City / Area <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Location" :size="17" />
                                <input
                                    type="text"
                                    id="fcLocationInput"
                                    name="location"
                                    class="sa-input"
                                    value="{{ old('location', $drawerFoodcourt?->location) }}"
                                    placeholder="e.g., Jakarta"
                                    required
                                >
                            </div>
                            @error('location')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcAddress">Full Address</label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Location" :size="17" />
                                <input
                                    type="text"
                                    id="fcAddress"
                                    name="address"
                                    class="sa-input"
                                    value="{{ old('address', $drawerFoodcourt?->address) }}"
                                    placeholder="Street, building, floor, and area"
                                >
                            </div>
                            @error('address')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="fc-form-grid fc-grid-3" style="margin-top: 16px;">
                        <div class="sa-field">
                            <label for="fcOpenTime">Opening Time</label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Time" :size="17" />
                                <input type="time" id="fcOpenTime" name="open_time" class="sa-input" value="{{ $openTimeValue }}">
                            </div>
                            @error('open_time')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcCloseTime">Closing Time</label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Time" :size="17" />
                                <input type="time" id="fcCloseTime" name="close_time" class="sa-input" value="{{ $closeTimeValue }}">
                            </div>
                            @error('close_time')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcTotalTables">Total Tables</label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Table" :size="17" />
                                <input
                                    type="number"
                                    id="fcTotalTables"
                                    name="total_tables"
                                    class="sa-input"
                                    value="{{ old('total_tables', $drawerFoodcourt?->total_tables ?? 0) }}"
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
                </section>

                <section class="fc-form-section">
                    <div class="fc-section-title">
                        <span class="fc-section-icon">
                            <x-superadmin.icon name="Administrator" :size="19" />
                        </span>
                        <div>
                            <h3>Assign Food Court Admin Account</h3>
                            <p>This account can sign in to manage the food court and its food stalls.</p>
                        </div>
                    </div>

                    <div class="fc-form-grid">
                        <div class="sa-field">
                            <label for="fcOwnerName">Admin Name <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="User-Account" :size="17" />
                                <input
                                    type="text"
                                    id="fcOwnerName"
                                    name="owner_name"
                                    class="sa-input"
                                    value="{{ old('owner_name', $drawerAdmin?->name) }}"
                                    placeholder="Full name"
                                    required
                                >
                            </div>
                            @error('owner_name')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="sa-field">
                            <label for="fcOwnerEmail">Admin Email <span class="fc-required">*</span></label>
                            <div class="fc-input-icon">
                                <x-superadmin.icon name="Email" :size="17" />
                                <input
                                    type="email"
                                    id="fcOwnerEmail"
                                    name="owner_email"
                                    class="sa-input"
                                    value="{{ old('owner_email', $drawerAdmin?->email) }}"
                                    placeholder="admin@foodcourt.com"
                                    required
                                >
                            </div>
                            @error('owner_email')
                                <span class="fc-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="sa-field" style="margin-top: 16px;">
                        <label for="fcOwnerPassword">
                            {{ $isEditing ? 'New Password' : 'Initial Password' }}
                            @if(! $isEditing)
                                <span class="fc-required">*</span>
                            @endif
                        </label>
                        <div class="fc-input-icon">
                            <x-superadmin.icon name="Password" :size="17" />
                            <input
                                type="password"
                                id="fcOwnerPassword"
                                name="owner_password"
                                class="sa-input"
                                placeholder="{{ $isEditing ? 'Leave blank to keep the current password' : 'Minimum 8 characters' }}"
                                minlength="8"
                                autocomplete="new-password"
                                @required(! $isEditing)
                            >
                        </div>
                        <span class="sa-hint">
                            {{ $isEditing ? 'Leave this blank if the current password should remain unchanged.' : 'Minimum 8 characters. Share this securely with the food court admin.' }}
                        </span>
                        @error('owner_password')
                            <span class="fc-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </section>
            </div>

            <footer class="fc-drawer-footer">
                <a href="{{ $closeDrawerUrl }}" class="sa-btn fc-btn-cancel">Cancel</a>
                <button type="submit" class="sa-btn sa-btn-primary">
                    <x-superadmin.icon name="Food-Court" :size="17" />
                    Save Food Court
                </button>
            </footer>
        </form>
    </aside>
@endif
@endsection

@push('styles')
<style>
    .fc-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 22px;
    }

    .fc-summary .sa-stat-card {
        padding: 18px 20px;
    }

    .fc-filter-card {
        margin-bottom: 22px;
        overflow: visible;
    }

    .fc-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(220px, 0.8fr) auto;
        gap: 16px;
        align-items: end;
        padding: 20px 24px 0;
    }

    .fc-filter-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .fc-filter-field > label {
        font-size: 12px;
        font-weight: 600;
        color: var(--sa-muted);
    }

    .fc-input-icon {
        position: relative;
        display: flex;
        align-items: center;
        min-width: 0;
    }

    .fc-input-icon > .sa-icon,
    .fc-input-icon > svg {
        position: absolute;
        left: 12px;
        color: var(--sa-muted);
        pointer-events: none;
        z-index: 1;
    }

    .fc-input-icon .sa-input,
    .fc-input-icon .sa-select {
        height: 42px;
        padding-left: 38px;
    }

    .fc-input-icon .sa-select {
        appearance: none;
        background-image: linear-gradient(45deg, transparent 50%, var(--sa-muted) 50%), linear-gradient(135deg, var(--sa-muted) 50%, transparent 50%);
        background-position: calc(100% - 17px) 18px, calc(100% - 12px) 18px;
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
        padding-right: 34px;
    }

    .fc-filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .fc-filter-actions .sa-btn {
        height: 42px;
    }

    .fc-filter-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-top: 18px;
        padding: 16px 24px 20px;
        border-top: 1px solid var(--sa-border-soft);
    }

    .fc-status-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .fc-filter-label {
        margin-right: 3px;
        font-size: 12px;
        font-weight: 600;
        color: var(--sa-muted);
    }

    .fc-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 32px;
        padding: 0 14px;
        border: 1px solid var(--sa-border);
        border-radius: 999px;
        background: var(--sa-surface);
        color: var(--sa-muted);
        font-size: 12px;
        font-weight: 600;
        transition: background 160ms ease, border-color 160ms ease, color 160ms ease;
    }

    .fc-pill:hover {
        border-color: var(--sa-accent);
        color: var(--sa-primary);
        background: #F0FAFC;
    }

    .fc-pill.is-active {
        border-color: var(--sa-primary);
        background: var(--sa-primary);
        color: #FFFFFF;
    }

    .fc-result-count,
    .fc-result-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--sa-muted);
        white-space: nowrap;
    }

    .fc-result-chip {
        padding: 6px 10px;
        border: 1px solid var(--sa-border-soft);
        border-radius: 999px;
        background: var(--sa-surface-soft);
        color: var(--sa-primary);
    }

    .fc-table {
        min-width: 1080px;
    }

    .fc-table th {
        color: var(--sa-primary);
        background: #F2F9FB;
    }

    .fc-table td {
        padding-top: 16px;
        padding-bottom: 16px;
        color: var(--sa-body);
    }

    .fc-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 190px;
    }

    .fc-thumb {
        width: 58px;
        height: 44px;
        border-radius: 9px;
        overflow: hidden;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--sa-border-soft);
        background: var(--sa-surface-soft);
        color: var(--sa-primary);
    }

    .fc-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fc-info-copy,
    .fc-admin-copy,
    .fc-meta-stack {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 3px;
    }

    .fc-name {
        display: block;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 13px;
        font-weight: 700;
        color: var(--sa-text);
    }

    .fc-code {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: var(--sa-muted);
    }

    .fc-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        font-size: 12px;
        color: var(--sa-body);
    }

    .fc-meta .sa-icon {
        color: var(--sa-muted);
    }

    .fc-meta-sub {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 11px;
        color: var(--sa-muted);
    }

    .fc-meta-sub .sa-icon {
        color: #94A3B8;
    }

    .fc-capacity {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .fc-cap-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border-radius: 7px;
        background: rgba(0, 105, 137, 0.08);
        color: var(--sa-primary);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .fc-cap-badge .sa-icon {
        color: var(--sa-primary);
    }

    .fc-admin {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 190px;
    }

    .fc-admin-avatar {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(1, 167, 194, 0.12);
        color: var(--sa-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .fc-admin-copy .fc-meta {
        font-size: 12px;
        font-weight: 600;
        color: var(--sa-text);
    }

    .fc-status-cell {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
    }

    .fc-status-toggle {
        display: inline-flex;
    }

    .fc-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.3;
    }

    .fc-status-pill::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .fc-status-pill.is-active {
        background: #DCFCE7;
        color: #166534;
    }

    .fc-status-pill.is-inactive {
        background: #FEE2E2;
        color: #991B1B;
    }

    .fc-actions {
        flex-wrap: nowrap;
    }

    .fc-actions .sa-btn {
        width: 34px;
        min-width: 34px;
        height: 34px;
        padding: 0;
    }

    .fc-drawer-overlay {
        position: fixed;
        inset: 0;
        z-index: 400;
        background: rgba(15, 23, 42, 0.48);
        opacity: 0;
        visibility: hidden;
        transition: opacity 200ms ease, visibility 200ms ease;
    }

    .fc-drawer-overlay.is-open {
        opacity: 1;
        visibility: visible;
    }

    .fc-drawer {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        z-index: 410;
        width: min(620px, 100vw);
        background: var(--sa-surface);
        border-left: 1px solid var(--sa-border);
        box-shadow: -18px 0 48px rgba(15, 23, 42, 0.16);
        transform: translateX(100%);
        transition: transform 220ms ease;
        display: flex;
        flex-direction: column;
    }

    .fc-drawer.is-open {
        transform: translateX(0);
    }

    .fc-drawer-form {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }

    .fc-drawer-head {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        flex-shrink: 0;
        padding: 20px 24px;
        border-bottom: 1px solid var(--sa-border-soft);
    }

    .fc-drawer-title {
        flex: 1;
        min-width: 0;
    }

    .fc-drawer-title h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--sa-text);
        line-height: 1.3;
    }

    .fc-drawer-title p {
        margin-top: 3px;
        font-size: 12px;
        color: var(--sa-muted);
    }

    .fc-drawer-close {
        width: 34px;
        height: 34px;
        border-radius: var(--sa-radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--sa-muted);
        font-size: 24px;
        line-height: 1;
        transition: background 160ms ease, color 160ms ease;
    }

    .fc-drawer-close:hover {
        background: var(--sa-surface-soft);
        color: var(--sa-primary);
    }

    .fc-drawer-body {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 24px;
    }

    .fc-drawer-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-shrink: 0;
        padding: 18px 24px;
        border-top: 1px solid var(--sa-border-soft);
        background: var(--sa-surface);
    }

    .fc-btn-cancel {
        background: var(--sa-bg);
        color: var(--sa-text);
        border-color: transparent;
    }

    .fc-btn-cancel:hover {
        background: #DDE0E4;
        color: var(--sa-text);
    }

    .fc-form-section + .fc-form-section {
        margin-top: 26px;
        padding-top: 26px;
        border-top: 1px solid var(--sa-border-soft);
    }

    .fc-section-title {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 18px;
    }

    .fc-section-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 105, 137, 0.09);
        color: var(--sa-primary);
    }

    .fc-section-title h3 {
        font-size: 14px;
        font-weight: 700;
        color: var(--sa-text);
        line-height: 1.35;
    }

    .fc-section-title p {
        margin-top: 2px;
        font-size: 12px;
        color: var(--sa-muted);
    }

    .fc-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .fc-form-grid.fc-grid-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .fc-form-grid .sa-field {
        margin-bottom: 0;
    }

    .fc-textarea-sm {
        min-height: 86px;
    }

    .fc-upload {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        border: 1px dashed var(--sa-border);
        border-radius: 10px;
        background: var(--sa-surface-soft);
        cursor: pointer;
        transition: border-color 160ms ease, background 160ms ease, box-shadow 160ms ease;
    }

    .fc-upload:hover {
        border-color: var(--sa-accent);
        background: #F5FCFD;
    }

    .fc-upload:focus-within {
        border-color: var(--sa-accent);
        box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.16);
    }

    .fc-upload-preview {
        width: 92px;
        height: 64px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--sa-border-soft);
        background: var(--sa-surface);
        color: var(--sa-primary);
    }

    .fc-upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fc-upload-copy {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .fc-upload-copy strong {
        font-size: 13px;
        font-weight: 600;
        color: var(--sa-text);
    }

    .fc-upload-copy small {
        font-size: 11px;
        color: var(--sa-muted);
        line-height: 1.45;
    }

    .fc-active-check {
        margin-top: 14px;
    }

    .fc-required {
        color: var(--sa-danger);
    }

    .fc-field-error {
        display: block;
        font-size: 11px;
        font-weight: 500;
        color: var(--sa-danger);
    }

    body.fc-drawer-open {
        overflow: hidden;
    }

    @media (max-width: 1100px) {
        .fc-filter-form {
            grid-template-columns: minmax(0, 1fr) minmax(220px, 0.65fr);
        }

        .fc-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 760px) {
        .fc-filter-form {
            grid-template-columns: 1fr;
            padding: 18px 18px 0;
        }

        .fc-filter-actions {
            width: 100%;
        }

        .fc-filter-actions .sa-btn {
            flex: 1;
        }

        .fc-filter-bottom {
            padding-left: 18px;
            padding-right: 18px;
        }

        .fc-drawer {
            width: 100vw;
        }

        .fc-drawer-head,
        .fc-drawer-body,
        .fc-drawer-footer {
            padding-left: 18px;
            padding-right: 18px;
        }

        .fc-form-grid,
        .fc-form-grid.fc-grid-3 {
            grid-template-columns: 1fr;
        }

        .fc-drawer-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .fc-drawer-footer .sa-btn {
            width: 100%;
        }

        .fc-summary {
            grid-template-columns: 1fr;
            gap: 14px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const drawer = document.getElementById('fcDrawer');
        const overlay = document.getElementById('fcDrawerOverlay');
        const bannerInput = document.getElementById('fcBannerInput');
        const bannerPreview = document.getElementById('fcUploadPreview');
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

        bannerInput?.addEventListener('change', () => {
            const file = bannerInput.files?.[0];

            if (!file || !bannerPreview) {
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', (event) => {
                bannerPreview.innerHTML = `<img src="${event.target.result}" alt="Selected cover photo preview">`;
            });
            reader.readAsDataURL(file);
        });

        drawer.querySelector('input:not([type="hidden"]), textarea')?.focus();
    })();
</script>
@endpush
