
@section('title', 'Lupa Password - FoodCourt Management')

@push('styles')
<style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-medium) 50%, var(--color-primary-light) 100%);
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
        background: linear-gradient(135deg, var(--color-primary-medium) 0%, var(--color-primary-light) 100%);
        color: var(--color-text-on-primary);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
    }

    .auth-link {
        display: block;
        text-align: center;
        margin-top: 18px;
        font-size: 14px;
        color: var(--color-primary-medium);
        text-decoration: none;
        font-weight: 600;
    }

    .alert {
        padding: 14px 18px;
        border-radius: var(--radius-lg);
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .alert-error {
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
    <h1 class="auth-title">Lupa Password</h1>
    <p class="auth-subtitle">Masukkan email akun Anda. Kami akan mengirimkan link untuk mengatur ulang password.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        </div>
        <button type="submit" class="auth-button">Kirim Link Reset</button>
    </form>

    <a href="{{ route('login') }}" class="auth-link">Kembali ke halaman login</a>
</div>
@endsection
