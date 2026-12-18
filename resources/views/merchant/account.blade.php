@extends('layouts.merchant')

@php
    $activeTab = request()->segment(3) ?? 'profile';
    $isProfile = $activeTab === 'profile' || $activeTab === null || $activeTab === '';
    $isInfo = $activeTab === 'info';
    $isPassword = $activeTab === 'password';
    $tabTitle = $isProfile ? 'Profile' : ($isInfo ? 'Foodstall Information' : 'Password');
@endphp

@section('title', 'Admin Foodstall - ' . $tabTitle)
@section('page-title', $tabTitle)
@section('breadcrumb', 'Account / ' . $tabTitle)

@section('content')
@if($errors->any() && !$isPassword)
<div class="sa-alert sa-alert-error" role="alert">
    <ul style="margin: 0; padding-left: 18px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($isProfile)
<!-- Profile Tab -->
<div class="sa-card" style="max-width: 768px;">
    <div class="sa-card-header">
        <div>
            <h2 class="sa-card-title">Profile</h2>
            <p class="sa-card-subtitle">Admin Foodstall account details.</p>
        </div>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('merchant.account.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                <span class="sa-avatar-lg">
                    <x-icon name="User-Account" :size="34" />
                </span>
                <div style="min-width: 0; overflow-wrap: anywhere;">
                    <strong style="display: block; font-size: 16px; color: var(--sa-text);">{{ auth()->user()->name }}</strong>
                    <span style="display: block; margin-top: 3px; font-size: 13px; color: var(--sa-muted);">{{ auth()->user()->email }}</span>
                    <span class="sa-badge is-active" style="margin-top: 8px;">Admin Foodstall</span>
                </div>
            </div>

            <div class="sa-field">
                <label for="name">Full Name <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <x-icon name="User-Account" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                    <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required class="sa-input" placeholder="Full name" style="padding-left: 40px;">
                </div>
                @error('name')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-field">
                <label for="email">Email <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <x-icon name="Email" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="sa-input" placeholder="email@foodstall.com" style="padding-left: 40px;">
                </div>
                @error('email')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-form-actions">
                <button type="submit" class="sa-btn sa-btn-primary">
                    <x-icon name="Save" :size="17" />
                    Save Profile
                </button>
            </div>
        </form>
    </div>
</div>
@elseif($isInfo)
<!-- Foodstall Information Tab -->
<div class="sa-card" style="max-width: 768px;">
    <div class="sa-card-header">
        <div>
            <h2 class="sa-card-title">Foodstall Information</h2>
            <p class="sa-card-subtitle">Manage your foodstall profile and operating details.</p>
        </div>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('merchant.account.info.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <section style="margin-bottom: 28px;">
                <h3 class="sa-section-title">Foodstall Identity</h3>

                <div class="sa-field">
                    <label for="merchant_name">Foodstall Name <span style="color: var(--sa-danger);">*</span></label>
                    <div style="position: relative;">
                        <x-icon name="Restaurant" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                        <input type="text" id="merchant_name" name="merchant_name" value="{{ old('merchant_name', $merchant->name) }}" required class="sa-input" placeholder="e.g., Warung Makmur" style="padding-left: 40px;">
                    </div>
                    @error('merchant_name')
                        <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sa-field">
                    <label for="merchant_description">Description</label>
                    <textarea id="merchant_description" name="merchant_description" class="sa-textarea" placeholder="Describe your foodstall, specialties, or unique selling points...">{{ old('merchant_description', $merchant->description) }}</textarea>
                </div>

                <div class="sa-field">
                    <label for="merchant_logo" style="display: inline-flex; align-items: center; gap: 7px;">
                        <x-icon name="photo" :size="16" class="sa-photo-icon" />
                        Foodstall Logo / Banner
                    </label>
                    @include('partials.image-cropper', [
                        'cropperId' => 'merchantLogoCropper',
                        'inputId' => 'merchant_logo',
                        'inputName' => 'merchant_logo',
                        'imageUrl' => $merchant->logo ? Storage::disk('uploads')->url($merchant->logo) : null,
                        'alt' => $merchant->name . ' logo',
                        'aspect' => '2 / 1',
                        'maxWidth' => 1200,
                        'filePrefix' => 'merchant',
                        'help' => 'Drag to position, pinch or scroll to zoom, then save.',
                    ])
                    <span class="sa-hint">Max 2MB, formats: JPG, PNG, GIF, SVG. The cropped result is saved when you click Save Changes.</span>
                </div>
            </section>

            <hr style="margin: 16px 0; border: none; border-top: 1px solid var(--sa-border-soft);">

            <section style="margin-bottom: 28px;">
                <h3 class="sa-section-title">Location &amp; Booth</h3>

                <div class="sa-form-grid">
                    <div class="sa-field">
                        <label for="location">Location / Area</label>
                        <div style="position: relative;">
                            <x-icon name="Location" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                            <input type="text" id="location" name="location" value="{{ old('location', $merchant->location ?? '') }}" class="sa-input" placeholder="e.g., Blok A, Lantai 1" style="padding-left: 40px;">
                        </div>
                    </div>

                    <div class="sa-field">
                        <label for="booth_number">Booth / Stall Number</label>
                        <div style="position: relative;">
                            <x-icon name="Table" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                            <input type="text" id="booth_number" name="booth_number" value="{{ old('booth_number', $merchant->booth_number ?? '') }}" class="sa-input" placeholder="e.g., A-12" style="padding-left: 40px;">
                        </div>
                    </div>
                </div>

                <div class="sa-field">
                    <label for="address">Full Address</label>
                    <textarea id="address" name="address" class="sa-textarea" rows="3" placeholder="Complete address including landmarks...">{{ old('address', $merchant->address ?? '') }}</textarea>
                </div>
            </section>

            <hr style="margin: 16px 0; border: none; border-top: 1px solid var(--sa-border-soft);">

            <section>
                <h3 class="sa-section-title">Operating Hours</h3>

                <div class="sa-form-grid">
                    <div class="sa-field">
                        <label for="open_time">Open Time</label>
                        <div style="position: relative;">
                            <x-icon name="Time" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                            <input type="time" id="open_time" name="open_time" value="{{ old('open_time', $merchant->open_time ? substr($merchant->open_time, 0, 5) : '') }}" class="sa-input" style="padding-left: 40px;">
                        </div>
                    </div>

                    <div class="sa-field">
                        <label for="close_time">Close Time</label>
                        <div style="position: relative;">
                            <x-icon name="Time" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                            <input type="time" id="close_time" name="close_time" value="{{ old('close_time', $merchant->close_time ? substr($merchant->close_time, 0, 5) : '') }}" class="sa-input" style="padding-left: 40px;">
                        </div>
                    </div>
                </div>
            </section>

            <div class="sa-form-actions" style="margin-top: 24px;">
                <button type="submit" class="sa-btn sa-btn-primary">
                    <x-icon name="Save" :size="17" />
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@else
<!-- Password Tab -->
<div class="sa-card" style="max-width: 576px; margin: 0 auto;">
    <div class="sa-card-header">
        <div style="text-align: center; width: 100%;">
            <span class="sa-stat-icon sa-stat-icon-primary" style="margin: 0 auto 10px;">
                <x-icon name="Password" :size="24" />
            </span>
            <h2 class="sa-card-title">Change Password</h2>
            <p class="sa-card-subtitle">Update the sign-in password for your Admin Foodstall account.</p>
        </div>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('merchant.account.password') }}" method="POST">
            @csrf
            @method('PUT')

            @if($errors->any())
            <div class="sa-alert sa-alert-error" role="alert" style="margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="sa-field">
                <label for="current_password">Current Password <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <x-icon name="Password" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                    <input type="password" id="current_password" name="current_password" required class="sa-input" placeholder="Enter current password" style="padding-left: 40px;" autocomplete="current-password">
                </div>
                @error('current_password')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-field">
                <label for="new_password">New Password <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <x-icon name="Password" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                    <input type="password" id="new_password" name="new_password" required minlength="8" class="sa-input" placeholder="Minimum 8 characters" style="padding-left: 40px;" autocomplete="new-password">
                </div>
                @error('new_password')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
                <span class="sa-hint">Minimum 8 characters</span>
            </div>

            <div class="sa-field">
                <label for="new_password_confirmation">Confirm New Password <span style="color: var(--sa-danger);">*</span></label>
                <div style="position: relative;">
                    <x-icon name="Password" :size="18" class="sa-input-icon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); pointer-events: none;" />
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" class="sa-input" placeholder="Re-enter new password" style="padding-left: 40px;" autocomplete="new-password">
                </div>
                @error('new_password_confirmation')
                    <span style="font-size: 12px; color: var(--sa-danger);">{{ $message }}</span>
                @enderror
            </div>

            <div class="sa-form-actions" style="margin-top: 24px;">
                <button type="submit" class="sa-btn sa-btn-primary">
                    <x-icon name="Password" :size="17" />
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
