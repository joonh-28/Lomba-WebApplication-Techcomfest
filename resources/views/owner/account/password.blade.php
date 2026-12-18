@extends('layouts.foodcourt')

@section('title', 'Password - Admin Food Court')
@section('page-title', 'Password')
@section('breadcrumb', 'Password')
@section('search-placeholder', 'Search settings...')

@section('content')
<div class="sa-card" style="max-width: 576px; margin: 0 auto;">
    <div class="sa-card-header">
        <div style="text-align: center; width: 100%;">
            <span class="sa-stat-icon sa-stat-icon-primary" style="margin: 0 auto 10px;">
                <x-icon name="Password" :size="24" />
            </span>
            <h2 class="sa-card-title">Change Password</h2>
            <p class="sa-card-subtitle">Update the sign-in password for your Food Court Admin account.</p>
        </div>
    </div>
    <div class="sa-card-body">
        <form action="{{ route('owner.account.password') }}" method="POST">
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
@endsection
