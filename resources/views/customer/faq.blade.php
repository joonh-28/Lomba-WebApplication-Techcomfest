@extends('layouts.app')

@section('title', 'FAQ - FlavorLand')

@php
    $questions = [
        [
            'q' => 'Apa itu FlavorLand?',
            'a' => 'FlavorLand adalah platform pemesanan makanan online untuk food court. Kamu bisa melihat menu dari beberapa merchant di satu food court, memesan dari meja, lalu mengambil pesanan tanpa mengantri di kasir.',
        ],
        [
            'q' => 'Apakah saya harus membuat akun untuk memesan?',
            'a' => 'Tidak, karena pemesanan dilakukan tanpa akun dan memesan sesuai meja yang ada, tapi tetap diharuskan mengisi nama dan nomor telepon sebagai identitas penerima makanan.',
        ],
        [
            'q' => 'Apakah saya bisa memesan beberapa makanan dari gerai yang berbeda sekaligus dalam satu transaksi?',
            'a' => 'Ya, bisa. Kamu dapat memilih berbagai menu dari gerai makanan yang berbeda-beda, memasukkannya ke keranjang, lalu melakukan pembayaran cukup satu kali.',
        ],
        [
            'q' => 'Metode pembayaran apa saja yang tersedia?',
            'a' => 'Kami menerima pembayaran melalui QRIS, e-wallet (Gopay, OVO, DANA, ShopeePay), dan transfer bank (Virtual Account).',
        ],
        [
            'q' => 'Apakah harga menu pada website sama dengan harga di tempat?',
            'a' => 'Ya, harga menu yang ada pada webssite sama dengan harga masing masing gerai (belum termasuk pajak restoran atau biaya layanan)',
        ],
        [
            'q' => 'Bagaimana saya tahu jika pesanan saya sudah siap?',
            'a' => 'Kamu bisa cek status pesanan pada website yang akan menyesuaikan kondisi pesanan anda seperti: menunggu pembayaran, menunggu antrean, pesanan sedang disiapkan, pesanan sedang diantarkan',
        ],
        [
            'q' => 'Apakah pesanan bisa diubah setelah checkout?',
            'a' => 'Tidak. Pesanan langsung diteruskan ke merchant, jadi periksa kembali keranjang sebelum menyelesaikan checkout.',
        ],
        [
            'q' => 'Apakah makanan akan diantar ke meja atau harus diambil sendiri?',
            'a' => 'Makanan yang sudah selesai disiapkan akan langsung di antar ke meja yang sudah dipilih pada halaman website',
        ],
        [
            'q' => 'Apakah saya menerima bukti pembayaran?',
            'a' => 'Konfirmasi tampil di halaman pelacakan pesanan setelah checkout, lengkap dengan nomor pesanan dan rincian menu.',
        ],
    ];
@endphp

@push('styles')
<style>
    :root {
        --faq-bg: var(--color-bg-secondary);
        --faq-ink: var(--color-text-primary);
        --faq-muted: var(--color-text-secondary);
        --faq-accent: var(--color-primary);
        --faq-line: var(--color-border);
    }

    body {
        background: var(--faq-bg);
        padding-top: 64px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .faq-page {
        flex: 1;
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 56px 24px 96px;
    }

    .faq-title {
        font-weight: 700;
        font-size: 42px;
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: var(--faq-ink);
        max-width: 900px;
        margin-bottom: 20px;
    }

    .faq-title em {
        color: var(--faq-accent);
    }


    .faq-list {
        max-width: 960px;
        border-top: 1px solid var(--faq-line);
    }

    .faq-item {
        border-bottom: 1px solid var(--faq-line);
    }

    .faq-question {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        width: 100%;
        padding: 24px 0;
        text-align: left;
        cursor: pointer;
    }

    .faq-question__text {
        font-size: 16px;
        font-weight: 600;
        line-height: 1.5;
        color: var(--faq-ink);
        transition: color var(--transition-fast);
    }

    .faq-question:hover .faq-question__text {
        color: var(--faq-accent);
    }

    .faq-question:focus-visible {
        outline: 2px solid var(--faq-accent);
        outline-offset: 4px;
    }

    .faq-toggle {
        position: relative;
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        margin-top: 2px;
        transition: transform var(--transition-base);
    }

    .faq-toggle::before,
    .faq-toggle::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        background: var(--faq-accent);
    }

    .faq-toggle::before {
        width: 16px;
        height: 1.5px;
        transform: translate(-50%, -50%);
    }

    .faq-toggle::after {
        width: 1.5px;
        height: 16px;
        transform: translate(-50%, -50%);
    }

    .faq-item.is-open .faq-toggle {
        transform: rotate(45deg);
    }

    .faq-answer {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows var(--transition-base);
    }

    .faq-item.is-open .faq-answer {
        grid-template-rows: 1fr;
    }

    .faq-answer__inner {
        overflow: hidden;
        visibility: hidden;
        transition: visibility var(--transition-base);
    }

    .faq-item.is-open .faq-answer__inner {
        visibility: visible;
    }

    .faq-answer p {
        max-width: 68ch;
        padding-bottom: 26px;
        font-size: 15px;
        line-height: 1.75;
        color: var(--faq-muted);
    }

    .footer {
        background: var(--color-bg-primary);
    }

    @media (max-width: 768px) {
        body {
            padding-top: 56px;
        }

        .faq-page {
            padding: 40px 16px 64px;
        }

        .faq-title {
            font-size: 30px;
        }

        .faq-question {
            gap: 16px;
            padding: 20px 0;
        }

        .faq-question__text {
            font-size: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .faq-toggle,
        .faq-answer,
        .faq-answer__inner {
            transition: none;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<main class="faq-page">
    <h1 class="faq-title">Ada yang bisa <em>kami bantu?</em></h1>

    <div class="faq-list">
        @foreach ($questions as $index => $item)
            <div class="faq-item">
                <button
                    type="button"
                    class="faq-question"
                    aria-expanded="false"
                    aria-controls="faq-answer-{{ $index }}"
                >
                    <span class="faq-question__text">{{ $item['q'] }}</span>
                    <span class="faq-toggle" aria-hidden="true"></span>
                </button>
                <div class="faq-answer" id="faq-answer-{{ $index }}">
                    <div class="faq-answer__inner">
                        <p>{{ $item['a'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')

@push('scripts')
<script>
    (function () {
        'use strict';

        document.querySelectorAll('.faq-question').forEach(function (button) {
            button.addEventListener('click', function () {
                const item = button.closest('.faq-item');
                const wasOpen = item.classList.contains('is-open');

                item.parentElement.querySelectorAll('.faq-item.is-open').forEach(function (openItem) {
                    openItem.classList.remove('is-open');
                    openItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                });

                if (! wasOpen) {
                    item.classList.add('is-open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });
    })();
</script>
@endpush
@endsection
