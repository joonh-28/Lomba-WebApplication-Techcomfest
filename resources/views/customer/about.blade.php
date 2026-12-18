@extends('layouts.app')

@section('title', 'Tentang Kami - FlavorLand')

@push('styles')
<style>
    :root {
        --about-ink: #1A1A2E;
        --about-muted: var(--color-text-secondary);
        --about-accent: var(--color-primary);
        --about-soft: #E6F4F8;
        --about-tint: #F5F6F7;
        --about-line: var(--color-border-light);
    }

    body {
        background: #FFFFFF;
        padding-top: 64px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .about-page {
        flex: 1;
        width: 100%;
    }

    .about-hero {
        max-width: 1120px;
        margin: 0 auto;
        padding: 64px 24px 24px;
    }

    .about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--about-accent);
        margin-bottom: 20px;
    }

    .about-eyebrow::before {
        content: '';
        width: 24px;
        height: 2px;
        background: currentColor;
    }

    .about-title {
        font-size: clamp(40px, 6vw, 56px);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.02em;
        color: var(--about-ink);
        margin-bottom: 24px;
    }

    .about-title em {
        font-style: normal;
        color: var(--about-accent);
    }

    .about-lead {
        max-width: 680px;
        font-size: 18px;
        line-height: 1.7;
        color: var(--about-muted);
    }

    .about-highlights {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 48px;
        padding: 20px;
        background: var(--about-soft);
        border-radius: var(--radius-xl);
    }

    .about-highlight {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 22px;
        background: #FFFFFF;
        border: 1px solid var(--about-line);
        border-radius: var(--radius-lg);
    }

    .about-highlight svg {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        margin-top: 2px;
        color: var(--about-accent);
    }

    .about-highlight__title {
        font-size: 15px;
        font-weight: 700;
        color: var(--about-ink);
        margin-bottom: 4px;
    }

    .about-highlight__text {
        font-size: 13px;
        line-height: 1.6;
        color: var(--about-muted);
    }

    .about-section {
        padding: 80px 24px;
    }

    .about-section--tint {
        background: var(--about-tint);
    }

    .about-section__inner {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 64px;
        max-width: 1120px;
        margin: 0 auto;
    }

    .about-kicker {
        display: block;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--about-accent);
        margin-bottom: 12px;
    }

    .about-section__title {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.01em;
        color: var(--about-ink);
    }

    .about-section__body p {
        max-width: 68ch;
        font-size: 16px;
        line-height: 1.8;
        color: var(--about-muted);
    }

    .about-section__body p + p {
        margin-top: 18px;
    }

    .about-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .about-card {
        padding: 28px;
        background: #FFFFFF;
        border: 1px solid var(--about-line);
        border-radius: var(--radius-xl);
    }

    .about-card__index {
        display: block;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--about-accent);
        margin-bottom: 16px;
    }

    .about-card h3 {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.4;
        color: var(--about-ink);
        margin-bottom: 10px;
    }

    .about-card p {
        font-size: 15px;
        line-height: 1.7;
        color: var(--about-muted);
    }

    .about-benefits {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        max-width: 1120px;
        margin: 40px auto 0;
    }

    .about-benefit {
        padding: 28px;
        background: #FFFFFF;
        border: 1px solid var(--about-line);
        border-radius: var(--radius-xl);
    }

    .about-benefit__number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin-bottom: 20px;
        background: var(--about-soft);
        border-radius: var(--radius-full);
        font-size: 14px;
        font-weight: 700;
        color: var(--about-accent);
    }

    .about-benefit h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--about-ink);
        margin-bottom: 10px;
    }

    .about-benefit p {
        font-size: 15px;
        line-height: 1.7;
        color: var(--about-muted);
    }

    .about-section--wide {
        padding-top: 80px;
        padding-bottom: 80px;
    }

    .about-section__header {
        max-width: 1120px;
        margin: 0 auto;
    }

    .about-cta {
        max-width: 1120px;
        margin: 0 auto;
        padding: 56px;
        background: var(--about-accent);
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 40px;
    }

    .about-cta h2 {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.01em;
        color: #FFFFFF;
        margin-bottom: 12px;
    }

    .about-cta p {
        font-size: 16px;
        line-height: 1.7;
        color: #D9F0F5;
        max-width: 52ch;
    }

    .about-cta__button {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 16px 32px;
        background: #FFFFFF;
        color: var(--about-accent);
        border-radius: var(--radius-full);
        font-size: 15px;
        font-weight: 700;
        transition: transform var(--transition-fast), box-shadow var(--transition-fast);
    }

    .about-cta__button:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .footer {
        background: #EAEBED;
    }

    @media (max-width: 900px) {
        .about-section__inner {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .about-benefits {
            grid-template-columns: 1fr;
        }

        .about-cta {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 768px) {
        body {
            padding-top: 56px;
        }

        .about-hero {
            padding: 40px 16px 16px;
        }

        .about-lead {
            font-size: 17px;
        }

        .about-highlights {
            grid-template-columns: 1fr;
            margin-top: 32px;
            padding: 12px;
        }

        .about-section {
            padding: 56px 16px;
        }

        .about-section--wide {
            padding-top: 56px;
            padding-bottom: 56px;
        }

        .about-section__title {
            font-size: 28px;
        }

        .about-cards {
            grid-template-columns: 1fr;
        }

        .about-cta {
            padding: 36px 24px;
        }

        .about-cta h2 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<main class="about-page">
    <header class="about-hero">
        <span class="about-eyebrow">Tentang FlavorLand</span>
        <h1 class="about-title">Tentang <em>Kami</em></h1>
        <p class="about-lead">FlavorLand memudahkan pesanan food court dalam satu transaksi. Pilih menu dari beberapa gerai, bayar sekali, lalu ambil pesanan tanpa mengantre di tiap gerai.</p>

        <div class="about-highlights">
            <div class="about-highlight">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 7h12l1.2 12.2a1 1 0 0 1-1 1.1H5.8a1 1 0 0 1-1-1.1L6 7Z"/>
                    <path d="M9 7a3 3 0 0 1 6 0"/>
                </svg>
                <div>
                    <p class="about-highlight__title">Pesan</p>
                    <p class="about-highlight__text">Satu keranjang untuk menu dari gerai mana pun.</p>
                </div>
            </div>
            <div class="about-highlight">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="6" width="18" height="12" rx="2"/>
                    <path d="M3 10h18"/>
                </svg>
                <div>
                    <p class="about-highlight__title">Bayar</p>
                    <p class="about-highlight__text">Satu pembayaran di akhir checkout.</p>
                </div>
            </div>
            <div class="about-highlight">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5"/>
                    <path d="M12 8v4.2l2.6 1.6"/>
                </svg>
                <div>
                    <p class="about-highlight__title">Ambil</p>
                    <p class="about-highlight__text">Pesanan siap diambil di gerai pembuatnya.</p>
                </div>
            </div>
        </div>
    </header>

    <section class="about-section" aria-labelledby="story-title">
        <div class="about-section__inner">
            <div>
                <span class="about-kicker">01</span>
                <h2 id="story-title" class="about-section__title">Cerita kami</h2>
            </div>
            <div class="about-section__body">
                <p>FlavorLand berawal dari pengalaman kami sendiri saat memesan makan di food court. Kami harus mengantre di satu gerai, menunggu pesanan, lalu mengulangi hal yang sama di gerai berikutnya. Saat datang beramai-ramai, proses itu memakan banyak waktu.</p>
                <p>Kami membuat satu alur pemesanan yang menampung semua permintaan meja. Setiap orang memilih menunya sendiri, lalu pesanan dikumpulkan dalam satu keranjang dan satu pembayaran.</p>
            </div>
        </div>
    </section>

    <section class="about-section about-section--tint" aria-labelledby="mission-title">
        <div class="about-section__inner">
            <div>
                <span class="about-kicker">02</span>
                <h2 id="mission-title" class="about-section__title">Misi kami</h2>
            </div>
            <div class="about-cards">
                <article class="about-card">
                    <span class="about-card__index">01</span>
                    <h3>Kemudahan bagi pelanggan food court</h3>
                    <p>Pesan dari berbagai gerai dalam satu keranjang dan satu kali pembayaran.</p>
                </article>
                <article class="about-card">
                    <span class="about-card__index">02</span>
                    <h3>Dukungan bagi UMKM kuliner</h3>
                    <p>Bantu pelaku usaha makanan dan minuman lokal menjangkau lebih banyak pelanggan dengan sistem yang efisien.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="about-section about-section--wide" aria-labelledby="why-title">
        <header class="about-section__header">
            <span class="about-kicker">03</span>
            <h2 id="why-title" class="about-section__title">Kenapa memesan di FlavorLand?</h2>
        </header>

        <div class="about-benefits">
            <article class="about-benefit">
                <span class="about-benefit__number">01</span>
                <h3>Pesan lintas gerai</h3>
                <p>Campur menu dari gerai mana pun di food court yang sama dalam satu transaksi.</p>
            </article>
            <article class="about-benefit">
                <span class="about-benefit__number">02</span>
                <h3>Tanpa antre</h3>
                <p>Pesan langsung dari meja lewat ponsel, tanpa mengantre di kasir tiap gerai.</p>
            </article>
            <article class="about-benefit">
                <span class="about-benefit__number">03</span>
                <h3>Pembayaran praktis</h3>
                <p>Bayar seluruh pesanan sekali di akhir checkout, bukan di tiap gerai.</p>
            </article>
        </div>
    </section>

    <section class="about-section" aria-labelledby="cta-title">
        <div class="about-cta">
            <div>
                <h2 id="cta-title">Siap menjelajahi rasa baru?</h2>
                <p>Lihat daftar gerai dan menu favoritmu hari ini, lalu nikmati kemudahan memesan makanan.</p>
            </div>
            <a href="{{ route('home') }}#foodcourt-list" class="about-cta__button">Temukan Foodcourt</a>
        </div>
    </section>
</main>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')
@endsection
