@extends('layouts.app')

@section('title', 'Portal Login Admin - FoodCourt')

@push('styles')
<style>
    body {
        background-color: #EAEBED;
    }

    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
        background-color: #EAEBED;
    }

    .auth-card {
        width: 100%;
        max-width: 440px;
        background: #FFFFFF;
        border: 1px solid #D6D8DC;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04), 0 2px 4px rgba(0, 0, 0, 0.03);
    }

    .auth-head {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
        margin-bottom: 24px;
    }

    .auth-badge {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 105, 137, 0.1);
        color: #006989;
    }

    .auth-title {
        font-size: 22px;
        font-weight: 700;
        color: #1E293B;
        letter-spacing: -0.2px;
    }

    .auth-subtitle {
        font-size: 13px;
        line-height: 1.5;
        color: #475569;
        max-width: 32ch;
    }

    .role-selector {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 4px;
        background: #EAEBED;
        border-radius: 12px;
        padding: 4px;
        margin-bottom: 20px;
    }

    .role-tab {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 10px 4px;
        border-radius: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        background: transparent;
        transition: background-color 150ms ease, color 150ms ease;
    }

    .role-tab:hover {
        color: #006989;
    }

    .role-tab.is-active {
        background: #006989;
        color: #FFFFFF;
    }

    .role-tab svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .auth-form {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .field label {
        font-size: 13px;
        font-weight: 600;
        color: #1E293B;
    }

    .input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        background: #FFFFFF;
        border: 1px solid #D6D8DC;
        border-radius: 10px;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .input-wrap:focus-within {
        border-color: #01A7C2;
        box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.18);
    }

    .input-wrap.is-invalid {
        border-color: #DC2626;
    }

    .input-prefix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding-left: 12px;
        color: #64748B;
        transition: color 150ms ease;
        pointer-events: none;
    }

    .input-wrap:focus-within .input-prefix {
        color: #006989;
    }

    .input-prefix svg {
        width: 18px;
        height: 18px;
    }

    .input-wrap input {
        flex: 1;
        min-width: 0;
        height: 44px;
        padding: 0 12px;
        font-size: 14px;
        color: #1E293B;
        background: transparent;
        outline: none;
        border: none;
    }

    .input-wrap input::placeholder {
        color: #64748B;
    }

    .toggle-password {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
        height: 44px;
        color: #64748B;
        background: transparent;
        transition: color 150ms ease;
    }

    .toggle-password:hover {
        color: #006989;
    }

    .toggle-password svg {
        width: 18px;
        height: 18px;
    }

    .forgot-row {
        display: flex;
        justify-content: flex-end;
        margin-top: -4px;
    }

    .link-btn {
        font-size: 13px;
        font-weight: 600;
        color: #006989;
        background: transparent;
        transition: color 150ms ease;
    }

    .link-btn:hover {
        color: #01A7C2;
    }

    .field-error {
        font-size: 12px;
        color: #B91C1C;
    }

    .auth-alert {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.45;
        margin-bottom: 16px;
    }

    .auth-alert.is-error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .auth-alert.is-success {
        background: #E0F2FE;
        border: 1px solid #BAE6FD;
        color: #006989;
    }

    .btn-primary-auth {
        width: 100%;
        height: 44px;
        border-radius: 10px;
        background: #006989;
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 150ms ease;
        margin-top: 4px;
    }

    .btn-primary-auth:hover {
        background: #01A7C2;
    }

    .btn-primary-auth:focus-visible {
        outline: 2px solid #01A7C2;
        outline-offset: 2px;
    }

    .forgot-head {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 20px;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        align-self: flex-start;
        font-size: 13px;
        font-weight: 600;
        color: #1E293B;
        background: transparent;
        transition: color 150ms ease;
    }

    .back-btn:hover {
        color: #006989;
    }

    .back-btn svg {
        width: 18px;
        height: 18px;
        color: #1E293B;
        transition: color 150ms ease;
    }

    .back-btn:hover svg {
        color: #006989;
    }

    .forgot-title {
        font-size: 20px;
        font-weight: 700;
        color: #1E293B;
    }

    .forgot-desc {
        font-size: 13px;
        line-height: 1.5;
        color: #475569;
    }

    .forgot-desc strong {
        color: #006989;
        font-weight: 600;
    }

    .is-hidden {
        display: none !important;
    }

    @media (max-width: 480px) {
        .auth-card {
            padding: 24px 20px;
        }

        .role-tab {
            font-size: 11px;
            padding: 9px 2px;
        }
    }
</style>
@endpush

@section('content')
@php
    $icons = [
        'restaurant' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c1.918 0 3.52 1.35 3.91 3.151a4 4 0 0 1 2.09 7.723l0 7.126h-12v-7.126a4 4 0 1 1 2.092 -7.723a4 4 0 0 1 3.908 -3.151"/><path d="M6.161 17.009l11.839 -.009"/></svg>',
        'foodcourt' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>',
        'administrator' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h2.5"/><path d="M17.001 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19.001 15.5v1.5"/><path d="M19.001 21v1.5"/><path d="M22.032 17.25l-1.299 .75"/><path d="M17.27 20l-1.3 .75"/><path d="M15.97 17.25l1.3 .75"/><path d="M20.733 20l1.3 .75"/></svg>',
        'email' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10"/><path d="M3 7l9 6l9 -6"/></svg>',
        'password' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0"/><path d="M15 9h.01"/></svg>',
        'back' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg>',
        'eye' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>',
        'eye-off' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.68 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>',
    ];

    $roles = [
        'merchant' => ['label' => 'Foodstall', 'icon' => 'restaurant', 'subtitle' => 'Masuk untuk mengelola operasional Foodstall Anda'],
        'owner' => ['label' => 'Foodcourt', 'icon' => 'foodcourt', 'subtitle' => 'Masuk untuk mengelola operasional Foodcourt Anda'],
        'superadmin' => ['label' => 'Administrator', 'icon' => 'administrator', 'subtitle' => 'Masuk untuk mengelola sistem sebagai Administrator'],
    ];

    $selectedRole = old('role', 'merchant');
    if (! array_key_exists($selectedRole, $roles)) {
        $selectedRole = 'merchant';
    }

    $forgotOpen = old('_source') === 'login_forgot' || session('forgot_open');
    $flashStatus = session('status');
    $loginErrors = $errors->has('email') || $errors->has('password') || $errors->has('role');
@endphp

<div class="auth-page">
    <div class="auth-card">
        {{-- Login View --}}
        <div id="login-view" class="{{ $forgotOpen ? 'is-hidden' : '' }}">
            <div class="auth-head">
                <span class="auth-badge">{!! $icons['restaurant'] !!}</span>
                <h1 class="auth-title">Portal Login Admin</h1>
                <p class="auth-subtitle" id="role-subtitle">{{ $roles[$selectedRole]['subtitle'] }}</p>
            </div>

            <div class="role-selector" role="group" aria-label="Pilih peran login">
                @foreach ($roles as $value => $role)
                    <button type="button"
                            class="role-tab {{ $selectedRole === $value ? 'is-active' : '' }}"
                            data-role="{{ $value }}"
                            data-subtitle="{{ $role['subtitle'] }}"
                            aria-pressed="{{ $selectedRole === $value ? 'true' : 'false' }}">
                        {!! $icons[$role['icon']] !!}
                        <span>{{ $role['label'] }}</span>
                    </button>
                @endforeach
            </div>

            @if (! $forgotOpen && $flashStatus && ! str_contains($flashStatus, 'link reset'))
                <div class="auth-alert is-success" role="status">{{ $flashStatus }}</div>
            @endif

            @if (! $forgotOpen && $loginErrors)
                <div class="auth-alert is-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="auth-form" novalidate>
                @csrf
                <input type="hidden" name="role" id="role-input" value="{{ $selectedRole }}">

                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap {{ $errors->has('email') ? 'is-invalid' : '' }}">
                        <span class="input-prefix">{!! $icons['email'] !!}</span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required>
                    </div>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap {{ $errors->has('password') ? 'is-invalid' : '' }}">
                        <span class="input-prefix">{!! $icons['password'] !!}</span>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               required>
                        <button type="button"
                                class="toggle-password"
                                id="toggle-password"
                                aria-label="Tampilkan password"
                                aria-pressed="false">
                            {!! $icons['eye'] !!}
                        </button>
                    </div>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="forgot-row">
                    <button type="button" class="link-btn" id="forgot-open">Lupa Password?</button>
                </div>

                <button type="submit" class="btn-primary-auth">Masuk</button>
            </form>
        </div>

        {{-- Forgot Password View --}}
        <div id="forgot-view" class="{{ $forgotOpen ? '' : 'is-hidden' }}">
            <div class="forgot-head">
                <button type="button" class="back-btn" id="forgot-back">
                    {!! $icons['back'] !!}
                    <span>Kembali ke Login</span>
                </button>
                <h2 class="forgot-title">Reset Password</h2>
                <p class="forgot-desc">
                    Masukkan email terdaftar untuk peran
                    <strong id="forgot-role-name">{{ $roles[$selectedRole]['label'] }}</strong>.
                    Kami akan mengirim link reset password ke email Anda.
                </p>
            </div>

            @if ($forgotOpen && $flashStatus)
                <div class="auth-alert is-success" role="status">{{ $flashStatus }}</div>
            @endif

            @if ($forgotOpen && $errors->has('email'))
                <div class="auth-alert is-error" role="alert">{{ $errors->first('email') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="auth-form" novalidate>
                @csrf
                <input type="hidden" name="_source" value="login_forgot">

                <div class="field">
                    <label for="forgot-email">Email</label>
                    <div class="input-wrap {{ $forgotOpen && $errors->has('email') ? 'is-invalid' : '' }}">
                        <span class="input-prefix">{!! $icons['email'] !!}</span>
                        <input type="email"
                               id="forgot-email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn-primary-auth">Kirim Link Reset Password</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const roleInput = document.getElementById('role-input');
        const roleTabs = document.querySelectorAll('.role-tab');
        const subtitle = document.getElementById('role-subtitle');
        const forgotRoleName = document.getElementById('forgot-role-name');

        roleTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                roleTabs.forEach(t => {
                    const active = t === tab;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-pressed', String(active));
                });
                roleInput.value = tab.dataset.role;
                subtitle.textContent = tab.dataset.subtitle;
                forgotRoleName.textContent = tab.querySelector('span').textContent;
            });
        });

        const password = document.getElementById('password');
        const togglePassword = document.getElementById('toggle-password');
        const eyeIcon = @json($icons['eye']);
        const eyeOffIcon = @json($icons['eye-off']);

        if (password && togglePassword) {
            togglePassword.addEventListener('click', () => {
                const visible = password.type === 'text';
                password.type = visible ? 'password' : 'text';
                const nowVisible = !visible;
                togglePassword.setAttribute('aria-pressed', String(nowVisible));
                togglePassword.setAttribute('aria-label', nowVisible ? 'Sembunyikan password' : 'Tampilkan password');
                togglePassword.innerHTML = nowVisible ? eyeOffIcon : eyeIcon;
            });
        }

        const loginView = document.getElementById('login-view');
        const forgotView = document.getElementById('forgot-view');
        const openBtn = document.getElementById('forgot-open');
        const backBtn = document.getElementById('forgot-back');

        if (openBtn && backBtn) {
            openBtn.addEventListener('click', () => {
                loginView.classList.add('is-hidden');
                forgotView.classList.remove('is-hidden');
                const forgotEmail = document.getElementById('forgot-email');
                if (forgotEmail) forgotEmail.focus();
            });

            backBtn.addEventListener('click', () => {
                forgotView.classList.add('is-hidden');
                loginView.classList.remove('is-hidden');
            });
        }
    })();
</script>
@endpush
