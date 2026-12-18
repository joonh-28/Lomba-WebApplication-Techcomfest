@extends('layouts.app')
@section('title', 'Reset Password - FoodCourt Management')

@push('styles')
<style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: var(--color-primary);
    }

    .auth-container {
        background: var(--color-bg-secondary);
        border-radius: var(--radius-xl);
        padding: 40px;
        max-width: 460px;
        width: 92%;
        box-shadow: var(--shadow-xl);
    }

    .auth-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 8px;
    }

    .auth-subtitle {
        font-size: 14px;
        color: var(--color-text-muted);
        margin-bottom: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 14px;
        color: var(--color-text-secondary);
    }

    .form-group input {
        padding: 13px 16px;
        font-size: 15px;
        border: 2px solid var(--color-border);
        border-radius: var(--radius-full);
        background: var(--color-bg-tertiary);
        color: var(--color-text-primary);
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--color-primary-light);
        background: var(--color-bg-secondary);
    }

    .auth-button {
        width: 100%;
        padding: 14px 24px;
        border: none;
        border-radius: var(--radius-full);
        background: var(--color-primary-medium);
        color: var(--color-text-on-primary);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
    }

    .alert-error {
        padding: 14px 18px;
        border-radius: var(--radius-lg);
        margin-bottom: 20px;
        font-size: 14px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    @media (max-width: 480px) {
        body {
            padding: 16px;
        }

        .auth-container {
            width: 100%;
            padding: 24px 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <h1 class="auth-title">Reset Password</h1>
    <p class="auth-subtitle">Masukkan password baru untuk akun Anda.</p>

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password" required autofocus autocomplete="new-password">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="auth-button">Simpan Password Baru</button>
    </form>
</div>
@endsection
