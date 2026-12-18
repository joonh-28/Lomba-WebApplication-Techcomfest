@extends('layouts.app')

@section('title', 'FoodCourt - Pesan Makanan Online')

@push('styles')
<style>
    /* Landing page token aliases (these names were never defined in layouts/app) */
    :root {
        --color-bg-primary: #ffffff;
        --primary-dark: var(--color-primary);
        --primary-medium: var(--color-primary-medium);
        --surface-white: var(--color-bg-secondary);
        --bg-main: var(--color-bg-primary);
        --text-secondary: var(--color-text-secondary);
        --text-muted: var(--color-text-muted);
        --text-on-primary: var(--color-text-on-primary);
        --text-on-accent: var(--color-text-on-primary);
        --border-primary: var(--color-border);
        --border-light: var(--color-border-light);
        --neutral-slate: var(--color-secondary);
        --accent-cta: var(--color-primary-light);
        --bg-overlay-dark: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.23) 16%, rgba(0, 0, 0, 0.15) 34%, rgba(0, 0, 0, 0.08) 54%, rgba(0, 0, 0, 0.03) 74%, rgba(0, 0, 0, 0.01) 88%, rgba(0, 0, 0, 0) 100%);
    }

    /* Landing page specific styles using design system variables */
    .category-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .tab {
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        color: var(--primary-dark);
        background: var(--bg-main);
        border: 1px solid var(--border-primary);
        border-radius: var(--radius-full);
        white-space: nowrap;
        transition: all var(--transition-fast);
    }

    .tab:hover {
        border-color: var(--primary-medium);
        background: #E0F4F9;
    }

    .tab.active {
        background: var(--primary-medium);
        color: var(--text-on-primary);
        border-color: var(--primary-medium);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .menu-card {
        background: var(--surface-white);
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--border-light);
        transition: all var(--transition-fast);
    }

    .menu-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    /* Shared section rhythm: same top/bottom padding and header spacing everywhere */
    .features {
        padding: 6px 0;
        background: var(--surface-white);
    }

    .foodcourt-section {
        /* Tighter top gap: sits right under the "Cara Menggunakan" section */
        padding: 48px 0 80px;
        background: #FDFEFD;
    }

    .section-header {
        text-align: center;
        margin: 0 auto 48px;
    }

    .section-title {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 12px;
    }

    .section-subtitle {
        font-size: 17px;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
    }

    .steps-container {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
    }

    .step {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 24px;
        position: relative;
        z-index: 2;
    }

    .step-number {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
        color: var(--primary-medium);
        background: #E0F4F9;
        border-radius: var(--radius-full);
        margin-bottom: 16px;
    }

    .step-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        background: var(--bg-main);
        color: var(--primary-medium);
        border-radius: var(--radius-xl);
        border: 2px solid #E0F4F9;
        margin-bottom: 16px;
    }

    .step-icon-dark {
        filter: brightness(0);
    }

    .step-title {
        font-size: 17px;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 8px;
    }

    .step-description {
        font-size: 13px;
        color: var(--text-secondary);
        line-height: 1.6;
    }

    /* Discover/Banner Section */
    .discover-banner {
        position: relative;
        z-index: 1;
        width: calc(100% - 32px);
        max-width: 1232px;
        margin: 0 auto;
        overflow: hidden;
        border-radius: 0 0 var(--radius-xl) var(--radius-xl);
        box-shadow: var(--shadow-xl);
    }

    .discover-track {
        display: flex;
        align-items: flex-start;
        height: 100%;
        transition: transform 600ms cubic-bezier(0.4, 0, 0.2, 1);
        will-change: transform;
    }

    .discover-slide {
        flex: 0 0 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        overflow: hidden;
    }

    .discover-bg-img {
        width: 100%;
        height: auto;
        display: block;
    }

    .discover-slide::before {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 30%;
        background: var(--bg-overlay-dark);
        z-index: 1;
        pointer-events: none;
    }

    .discover-content {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
        text-align: left;
        padding: 60px;
        padding-left: 140px ;
        max-width: 640px;
        color: var(--text-on-primary);
    }

    @media (min-width: 769px) {
        .discover-bg-img {
            height: 620px;
            object-fit: cover;
        }
    }

    .discover-title {
        font-size: 60px;
        font-weight: 800;
        margin-bottom: 16px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        letter-spacing: 1px;
        line-height: 1.1;
        color: #FFFFFF
    }

    .discover-subtitle {
        font-size: 20px;
        margin-bottom: 32px;
        opacity: 0.95;
        line-height: 1.5;
        color: #FFFFFF
    }

    .discover-btn {
        display: inline-block;
        padding: 16px 32px;
        font-size: 15px;
        background: #FFFFFF;
        color: var(--primary-dark);
        border: none;
        border-radius: var(--radius-full);
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
        transition: all var(--transition-fast);
    }

    .discover-btn:hover {
        background: var(--primary-dark);
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .discover-dots {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 28px;
    }

    .discover-dot {
        width: 12px;
        height: 12px;
        border-radius: var(--radius-full);
        background: rgba(255,255,255,0.45);
        cursor: pointer;
        transition: all var(--transition-fast);
        border: 2px solid transparent;
    }

    .discover-dot:hover {
        background: rgba(255,255,255,0.8);
    }

    .discover-dot.active {
        background: white;
        transform: scale(1.3);
    }

    /* Food Court List */
    .foodcourt-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .foodcourt-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-xl);
        padding: 24px;
        display: flex;
        gap: 24px;
        transition: all var(--transition-base);
        box-shadow: var(--shadow-md);
    }

    .foodcourt-card-link {
        position: absolute;
        inset: 0;
        z-index: 1;
        border-radius: inherit;
    }

    .foodcourt-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--border-primary);
    }

    .foodcourt-media {
        flex: 0 0 200px;
        align-self: flex-start;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: var(--radius-md);
        background: #F4F1EA;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .foodcourt-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .foodcourt-media img.foodcourt-media-icon {
        width: 64px;
        height: 64px;
        object-fit: contain;
        opacity: 0.35;
    }

    .foodcourt-info {
        flex: 1;
        min-width: 0;
        position: relative;
        padding-bottom: 48px;
    }

    .foodcourt-name {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 8px;
        color: var(--primary-dark);
    }

    .foodcourt-desc {
        font-size: 14px;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .foodcourt-maps {
        position: relative;
        z-index: 2;
        font-size: 14px;
        color: var(--primary-dark);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .foodcourt-maps:hover {
        color: var(--primary-medium);
    }

    .foodcourt-go {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 36px;
        height: 36px;
        border-radius: var(--radius-full);
        border: 1px solid var(--border-primary);
        background: #FFFFFF;
        color: var(--primary-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all var(--transition-fast);
    }

    .foodcourt-card:hover .foodcourt-go {
        background: var(--primary-medium);
        border-color: var(--primary-medium);
        color: var(--text-on-primary);
    }

    /* Scroll reveal (only armed when JS is present, so content is never stuck hidden) */
    .js-reveal .reveal {
        opacity: 0;
    }

    .js-reveal .reveal.is-visible {
        animation: reveal-in 600ms ease both;
        animation-delay: var(--reveal-delay, 0ms);
    }

    @keyframes reveal-in {
        from {
            opacity: 0;
            translate: 0 24px;
        }
        to {
            opacity: 1;
            translate: 0 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .js-reveal .reveal {
            opacity: 1;
            animation: none !important;
        }
    }

    @media (max-width: 1024px) {
        .foodcourt-list {
            grid-template-columns: 1fr;
        }
        .discover-content {
            padding-left: 60px;
        }
        .steps-container {
            flex-direction: column;
            gap: 32px;
        }
        .steps-container .step:not(:last-child)::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 32px;
            background: #E0F4F9;
        }
    }

    @media (max-width: 768px) {
        .features {
            padding: 56px 0;
        }
        .foodcourt-section {
            padding: 32px 0 56px;
        }
        .section-header {
            margin-bottom: 32px;
        }
        .discover-banner {
            width: 100%;
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
        }
        .discover-title {
            font-size: 26px;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        .discover-subtitle {
            font-size: 13px;
            margin-bottom: 16px;
            line-height: 1.4;
        }
        .discover-btn {
            padding: 10px 20px;
            font-size: 13px;
        }
        .discover-content {
            padding: 24px 20px;
            max-width: 88%;
        }
        .discover-dots {
            gap: 6px;
        }
        .discover-banner .discover-dots {
            bottom: 12px !important;
        }
        .discover-dot {
            width: 8px;
            height: 8px;
        }
        .foodcourt-media {
            flex-basis: 140px;
        }
        .foodcourt-name {
            font-size: 20px;
        }
        .menu-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .foodcourt-card {
            flex-direction: column;
            gap: 16px;
            padding: 16px;
        }
        .foodcourt-media {
            flex-basis: auto;
            width: 100%;
        }
        .foodcourt-name {
            font-size: 19px;
        }
    }

    /* Footer reveal: content scrolls over a fixed footer */
    .page-content {
        position: relative;
        z-index: 1;
        background: var(--bg-main);
        margin-bottom: var(--footer-height, 0px);
        padding-top: 36px;
    }

    /* Anchor targets clear the fixed navbar when jumped to */
    #cara-memesan,
    #foodcourt-list {
        scroll-margin-top: 88px;
    }

    .footer {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        margin-top: 0;
        background: #EAEBED;
    }

</style>
@endpush

@section('content')
@include('partials.landing-navbar')

<!-- Discover Banner Section (full bleed, behind navbar/gradient) -->
    <section class="discover-banner" aria-labelledby="discover-title" id="discoverBanner">
        <div class="discover-track" id="discoverTrack"></div>
        <div class="discover-dots" id="discoverDots" style="position: absolute; bottom: 28px; left: 50%; transform: translateX(-50%); z-index: 10;"></div>
    </section>

<div class="page-content">


<section id="cara-memesan" class="features" aria-labelledby="features-title">
    <div class="container">
        <header class="section-header reveal">
            <h2 id="how-it-works-title" class="section-title">Cara Pesan Menggunakan FlavorLand</h2>
            <p class="section-subtitle">Pesan makanan favorit Anda hanya dalam 5 langkah mudah</p>
        </header>
        <div class="steps-container">
            <article class="step reveal">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/Food-Court.svg') }}" alt="Pilih Food Court" width="32" height="32">
                </div>
                <h3 class="step-title">Pilih Food Court atau Scan Kode QR</h3>
                <p class="step-description">Temukan food court terdekat dari daftar atau scan kode QR di meja untuk langsung memulai pemesanan.</p>
            </article>
            <article class="step reveal">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/Restaurant.svg') }}" alt="Pilih Restoran" width="32" height="32">
                </div>
                <h3 class="step-title">Lihat dan Pilih Restoran</h3>
                <p class="step-description">Jelajahi berbagai restoran yang tersedia, lihat menu unggulan, dan pilih tempat makan favorit Anda.</p>
            </article>

            <article class="step reveal">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/Menu-List.svg') }}" alt="Pilih Menu" width="32" height="32">
                </div>
                <h3 class="step-title">Pilih Menu dan Masukkan ke Keranjang</h3>
                <p class="step-description">Pilih menu yang diinginkan, tentukan jumlah, dan tambahkan ke keranjang belanja. Bisa memesan dari banyak restoran sekaligus.</p>
            </article>

            <article class="step reveal">
                <div class="step-number">4</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/User-Account.svg') }}" alt="Isi Identitas dan Bayar" width="32" height="32">
                </div>
                <h3 class="step-title">Isi Identitas dan Lakukan Pembayaran</h3>
                <p class="step-description">Masukkan nama, nomor telpon, dan nomor meja, lalu bayar dengan QRIS, e-wallet, kartu, atau tunai. Transaksi aman dan terenkripsi.</p>
            </article>

            <article class="step reveal">
                <div class="step-number">5</div>
                <div class="step-icon">
                    <img class="step-icon-dark" src="{{ asset('icons/Time.svg') }}" alt="Tunggu Pesanan" width="32" height="32">
                </div>
                <h3 class="step-title">Tunggu Hingga Pesanan Diantarkan</h3>
                <p class="step-description">Duduk santai di meja Anda. Pesanan akan diantar langsung ke meja oleh tim food court. Nikmati makanan Anda!</p>
            </article>
        </div>
    </div>
</section>

<!-- How It Works Section -->

<!-- Food Court List Section -->
<section id="foodcourt-list" class="foodcourt-section" aria-labelledby="foodcourt-list-title">
    <div class="container">
        <header class="section-header reveal">
            <h2 id="foodcourt-list-title" class="section-title">Pilih Food Court</h2>
            <p class="section-subtitle">Temukan food court Anda saat ini dan mulai pesan makanan</p>
        </header>
        
        <div class="foodcourt-list">
            @forelse($foodcourts as $foodcourt)
            <div class="foodcourt-card reveal">
                <a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="foodcourt-card-link" aria-label="Buka {{ $foodcourt->name }}"></a>
                <div class="foodcourt-media">
                    @if($foodcourt->banner_image)
                        <img src="{{ Storage::disk('uploads')->url($foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}">
                    @else
                        <img src="{{ asset('icons/Food-Court.svg') }}" alt="" class="foodcourt-media-icon">
                    @endif
                </div>
                <div class="foodcourt-info">
                    <h3 class="foodcourt-name">{{ $foodcourt->name }}</h3>
                    @if($foodcourt->description)
                        <p class="foodcourt-desc">{{ $foodcourt->description }}</p>
                    @endif
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(trim($foodcourt->name . ' ' . $foodcourt->address)) }}"
                       class="foodcourt-maps" target="_blank" rel="noopener">Lihat di Google Maps &rarr;</a>
                    <span class="foodcourt-go" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0"/><path d="M13 6l6 6l-6 6"/></svg>
                    </span>
                </div>
            </div>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; background: var(--surface-white); border-radius: var(--radius-xl); border: 1px solid var(--border-light);">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 16px; color: var(--neutral-slate);"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/><path d="M5 21l0 -10.15"/><path d="M19 21l0 -10.15"/><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/></svg>
                <p style="font-size: 16px; color: var(--text-secondary);">Belum ada food court yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

</div>

@include('partials.landing-footer')

@push('scripts')
<script>
    // Discover Banner Carousel
    @php
        $bannerSlides = $banners->map(fn ($banner) => [
            'image' => $banner->image ? Storage::disk('uploads')->url($banner->image) : null,
            'title' => $banner->title,
            'subtitle' => $banner->subtitle,
            'link' => $banner->link_url,
            'showButton' => (bool) $banner->show_button,
        ]);
    @endphp
    const banners = @json($bannerSlides);
    const track = document.getElementById('discoverTrack');
    const dotsContainer = document.getElementById('discoverDots');

    const gradients = [
        'linear-gradient(135deg, var(--primary-dark) 0%, var(--accent-cta) 100%)',
        'linear-gradient(135deg, #1a4a6b 0%, var(--primary-dark) 100%)',
        'linear-gradient(135deg, var(--accent-cta) 0%, var(--neutral-slate) 100%)',
        'linear-gradient(135deg, #004d6e 0%, var(--accent-cta) 60%, var(--neutral-slate) 100%)',
    ];

    const slides = banners.length > 0 ? banners : [{ image: null, title: 'Discover', subtitle: 'Jelajahi food court terdekat dan temukan makanan favorit Anda', link: null, showButton: true }];
    let currentIndex = 0;
    let autoTimer = null;

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[char]);

    // Build slides
    slides.forEach((banner, i) => {
        const slide = document.createElement('div');
        slide.className = 'discover-slide';
        let imageHtml = '';
        if (banner.image) {
            imageHtml = `<img class="discover-bg-img" src="${escapeHtml(banner.image)}" alt="${escapeHtml(banner.title || 'Banner')}">`;
        } else {
            slide.style.background = gradients[i % gradients.length];
            slide.style.minHeight = window.matchMedia('(max-width: 768px)').matches ? '280px' : '620px';
        }

        const title = banner.title ? `<h2 class="discover-title">${escapeHtml(banner.title)}</h2>` : '';
        const desc = banner.subtitle ? `<p class="discover-subtitle">${escapeHtml(banner.subtitle)}</p>` : '';
        const button = banner.showButton
            ? `<a href="${banner.link ? escapeHtml(banner.link) : '#foodcourt-list'}"${banner.link ? ' target="_blank" rel="noopener noreferrer"' : ''} class="discover-btn">Lihat Semua Food Court</a>`
            : '';

        slide.innerHTML = `
            ${imageHtml}
            <div class="discover-content">
                ${title}
                ${desc}
                ${button}
            </div>`;
        track.appendChild(slide);
    });

    // Build dots
    slides.forEach((_, i) => {
        const dot = document.createElement('div');
        dot.className = 'discover-dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('role', 'button');
        dot.setAttribute('aria-label', `Slide ${i + 1}`);
        dot.addEventListener('click', () => goTo(i));
        dotsContainer.appendChild(dot);
    });

    function goTo(index) {
        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
        dotsContainer.querySelectorAll('.discover-dot').forEach((d, i) => {
            d.classList.toggle('active', i === currentIndex);
        });
    }

    function startAuto() {
        autoTimer = setInterval(() => goTo(currentIndex + 1), 5000);
    }

    function stopAuto() {
        clearInterval(autoTimer);
    }

    // Pause on hover
    track.addEventListener('mouseenter', stopAuto);
    track.addEventListener('mouseleave', startAuto);

    // Touch swipe
    let touchStartX = 0;
    track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
            stopAuto();
            goTo(diff > 0 ? currentIndex + 1 : currentIndex - 1);
            startAuto();
        }
    });

    goTo(0);
    startAuto();

    // Scroll reveal for the feature and food court sections
    document.documentElement.classList.add('js-reveal');
    const revealItems = document.querySelectorAll('.reveal');
    const groupCounts = new Map();

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.15, rootMargin: '0px' });

        revealItems.forEach(el => {
            const parent = el.parentElement;
            const index = groupCounts.get(parent) ?? 0;
            groupCounts.set(parent, index + 1);
            el.style.setProperty('--reveal-delay', `${Math.min(index, 2) * 100}ms`);
            revealObserver.observe(el);
        });
    } else {
        revealItems.forEach(el => el.classList.add('is-visible'));
    }

    // Category tabs filter
    const tabs = document.querySelectorAll('.category-tabs .tab');
    const menuGrid = document.getElementById('menuGrid');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
            // Filter logic would go here
        });
    });
    // Footer reveal: keep the spacer sized to the fixed footer
    const footer = document.querySelector('.footer');
    if (footer) {
        const syncFooterHeight = () => {
            document.documentElement.style.setProperty('--footer-height', `${footer.offsetHeight}px`);
        };
        syncFooterHeight();
        if ('ResizeObserver' in window) {
            new ResizeObserver(syncFooterHeight).observe(footer);
        } else {
            window.addEventListener('resize', syncFooterHeight);
        }
    }
</script>
@endpush
@endsection