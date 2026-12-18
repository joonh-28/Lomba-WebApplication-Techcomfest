@extends('layouts.app')

@section('title', 'Kontak - FlavorLand')

@php
    // Ganti nomor WhatsApp (format 62...) dan email di sini.
    $whatsappNumber = '6281369842290';
    $whatsappDisplay = '+62 813-6984-2290';
    $email = 'contact@flavorland.shop';
@endphp

@push('styles')
<style>
    body {
        background: #FFFFFF;
        padding-top: 64px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .contact-page {
        flex: 1;
        max-width: 720px;
        margin: 0 auto;
        padding: 64px 24px;
        text-align: center;
    }

    .contact-page h1 {
        font-size: 36px;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 32px;
    }

    .contact-links {
        display: flex;
        flex-direction: column;
        gap: 16px;
        max-width: 480px;
        margin: 0 auto;
    }

    .contact-card {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        padding: 20px 24px;
        background: #FFFFFF;
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        font-size: 20px;
        font-weight: 600;
        color: var(--color-primary);
        transition: transform var(--transition-fast), box-shadow var(--transition-fast), border-color var(--transition-fast);
    }

    .contact-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--color-primary-light);
    }

    .contact-card svg {
        flex-shrink: 0;
        width: 28px;
        height: 28px;
    }

    .contact-card--whatsapp svg {
        color: #25D366;
    }

    .footer {
        background: #EAEBED;
    }

    @media (max-width: 600px) {
        body {
            padding-top: 56px;
        }

        .contact-page {
            padding: 40px 16px;
        }

        .contact-page h1 {
            font-size: 28px;
            margin-bottom: 24px;
        }

        .contact-card {
            padding: 16px;
            gap: 12px;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .contact-card svg {
            width: 24px;
            height: 24px;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<main class="contact-page">
    <h1>Kontak</h1>

    <div class="contact-links">
        <a class="contact-card contact-card--whatsapp" href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
            </svg>
            <span>WhatsApp: {{ $whatsappDisplay }}</span>
        </a>
        <a class="contact-card" href="mailto:{{ $email }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
            </svg>
            <span>Email: {{ $email }}</span>
        </a>
    </div>
</main>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')
@endsection
