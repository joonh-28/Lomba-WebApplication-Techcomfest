@extends('layouts.superadmin')

@section('title', 'Manage Food Court - Superadmin')
@section('page-title', 'Manage Food Court')
@section('breadcrumb', 'Foodcourts Manage / Manage Accounts')
@section('search-placeholder', 'Search food courts...')

@php
    $admin = $foodcourt->owners->sortBy('id')->first();
    $openTime = $foodcourt->open_time ? substr((string) $foodcourt->open_time, 0, 5) : null;
    $closeTime = $foodcourt->close_time ? substr((string) $foodcourt->close_time, 0, 5) : null;
@endphp

@section('content')
<a href="{{ route('superadmin.foodcourts.index') }}" class="sa-back-link">
    <x-superadmin.icon name="Back-Button" :size="17" />
    Back to Foodcourts Manage
</a>

<div class="sa-page-head">
    <div>
        <h2>{{ $foodcourt->name }}</h2>
        <p>Review food court details and manage the login credentials for its admin and food stall sub-users.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('superadmin.foodcourts.index', ['edit' => $foodcourt->id]) }}" class="sa-btn sa-btn-secondary">
            <x-superadmin.icon name="edit" :size="16" />
            Edit Food Court
        </a>
    </div>
</div>

<div class="sa-stack">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Food Court Information</h3>
                <p class="sa-card-subtitle">Operational details currently shown on the platform.</p>
            </div>
            <span class="sa-badge {{ $foodcourt->is_active ? 'is-active' : 'is-inactive' }}">
                {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="sa-card-body">
            @if($foodcourt->banner_image)
                <img src="{{ Storage::disk('uploads')->url($foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}" class="sa-info-banner">
            @endif

            <div class="sa-info-grid">
                <div class="sa-info-item">
                    <label>Food Court Name</label>
                    <p>{{ $foodcourt->name }}</p>
                </div>

                <div class="sa-info-item">
                    <label>Location</label>
                    <p>{{ $foodcourt->location }}</p>
                </div>

                <div class="sa-info-item">
                    <label>Full Address</label>
                    <p>{{ $foodcourt->address ?: '-' }}</p>
                </div>

                <div class="sa-info-item">
                    <label>Operating Hours</label>
                    <p>
                        @if($openTime && $closeTime)
                            {{ $openTime }} &ndash; {{ $closeTime }}
                        @else
                            Not set
                        @endif
                    </p>
                </div>

                <div class="sa-info-item">
                    <label>Total Tables</label>
                    <p>{{ number_format($foodcourt->total_tables) }}</p>
                </div>

                <div class="sa-info-item">
                    <label>Assigned Admin</label>
                    <p>{{ $admin?->name ?? 'Unassigned' }}</p>
                </div>
            </div>

            @if($foodcourt->description)
                <div class="sa-divider"></div>
                <div class="sa-info-item">
                    <label>Description</label>
                    <p>{{ $foodcourt->description }}</p>
                </div>
            @endif

            <p class="sa-hint" style="margin-top: 18px;">
                Use the Edit Food Court action above to update basic information, location, operating hours, table capacity, or the assigned admin account.
            </p>
        </div>
    </div>

    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Account Credentials</h3>
                <p class="sa-card-subtitle">Update login emails and reset passwords. Leave passwords blank to keep the current ones.</p>
            </div>
        </div>

        <div class="sa-card-body">
            <form action="{{ route('superadmin.foodcourts.update', $foodcourt->id) }}" method="POST">
                @csrf
                @method('PUT')

                <h3 class="sa-section-heading">Food Court Admin Account</h3>
                <p class="sa-section-copy">Login credentials for the food court owner/admin.</p>

                @forelse($foodcourt->owners as $owner)
                    <div class="sa-account-block">
                        <p class="sa-account-title">{{ $owner->name }}</p>

                        <div class="sa-form-grid">
                            <div class="sa-field">
                                <label for="owner-{{ $owner->id }}-email">Email <span style="color: var(--sa-danger);">*</span></label>
                                <input
                                    type="email"
                                    id="owner-{{ $owner->id }}-email"
                                    name="owners[{{ $owner->id }}][email]"
                                    class="sa-input"
                                    value="{{ old("owners.{$owner->id}.email", $owner->email) }}"
                                    required
                                >
                                @error("owners.{$owner->id}.email")
                                    <span class="sa-hint" style="color: var(--sa-danger);">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sa-field">
                                <label for="owner-{{ $owner->id }}-password">New Password</label>
                                <input
                                    type="password"
                                    id="owner-{{ $owner->id }}-password"
                                    name="owners[{{ $owner->id }}][password]"
                                    class="sa-input"
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Leave blank to keep current"
                                >
                                @error("owners.{$owner->id}.password")
                                    <span class="sa-hint" style="color: var(--sa-danger);">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="sa-section-copy">No food court admin account found. Use Edit Food Court to assign one.</p>
                @endforelse

                <div class="sa-divider"></div>

                <h3 class="sa-section-heading">Food Stall Sub-User Accounts</h3>
                <p class="sa-section-copy">Login credentials for each food stall account under this food court.</p>

                @if($foodcourt->merchants->count() > 0)
                    @foreach($foodcourt->merchants as $merchant)
                        <div class="sa-account-block">
                            <p class="sa-account-title">{{ $merchant->name }}</p>

                            @forelse($merchant->users as $user)
                                <div style="{{ $loop->last ? '' : 'padding-bottom: 16px; margin-bottom: 16px; border-bottom: 1px solid var(--sa-border-soft);' }}">
                                    <p class="sa-section-copy" style="margin-bottom: 12px; font-weight: 600; color: var(--sa-text);">{{ $user->name }}</p>

                                    <div class="sa-form-grid">
                                        <div class="sa-field">
                                            <label for="merchant-user-{{ $user->id }}-email">Email <span style="color: var(--sa-danger);">*</span></label>
                                            <input
                                                type="email"
                                                id="merchant-user-{{ $user->id }}-email"
                                                name="merchant_users[{{ $user->id }}][email]"
                                                class="sa-input"
                                                value="{{ old("merchant_users.{$user->id}.email", $user->email) }}"
                                                required
                                            >
                                            @error("merchant_users.{$user->id}.email")
                                                <span class="sa-hint" style="color: var(--sa-danger);">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="sa-field">
                                            <label for="merchant-user-{{ $user->id }}-password">New Password</label>
                                            <input
                                                type="password"
                                                id="merchant-user-{{ $user->id }}-password"
                                                name="merchant_users[{{ $user->id }}][password]"
                                                class="sa-input"
                                                minlength="8"
                                                autocomplete="new-password"
                                                placeholder="Leave blank to keep current"
                                            >
                                            @error("merchant_users.{$user->id}.password")
                                                <span class="sa-hint" style="color: var(--sa-danger);">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="sa-hint">No sub-user account for this food stall.</p>
                            @endforelse
                        </div>
                    @endforeach
                @else
                    <div class="sa-account-block">
                        <p class="sa-hint" style="margin: 0;">No food stalls are registered in this food court yet.</p>
                    </div>
                @endif

                <div class="sa-form-actions">
                    <button type="submit" class="sa-btn sa-btn-primary">Update Accounts</button>
                    <a href="{{ route('superadmin.foodcourts.index') }}" class="sa-btn sa-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
