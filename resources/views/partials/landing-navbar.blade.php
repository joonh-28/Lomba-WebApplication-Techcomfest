<nav class="landing-navbar {{ ($solid ?? false) ? 'landing-navbar--solid' : '' }}" id="landingNavbar" role="navigation" aria-label="Navigasi utama">
    <div class="landing-navbar__container">
        <div class="landing-navbar__left">
            <a href="{{ route('home') }}" class="landing-navbar__logo" aria-label="FlavorLand - Beranda">
                <span class="landing-navbar__logo-flavor">flavor</span>
                <span class="landing-navbar__logo-land">Land</span>
            </a>
        </div>
        <div class="landing-navbar__right" id="landingNavbarMenu">
            <a href="{{ route('customer.about') }}" class="landing-navbar__link">Tentang Kami</a>
            <a href="{{ route('home') }}#cara-memesan" class="landing-navbar__link">Cara Memesan</a>
            <a href="{{ route('customer.contact') }}" class="landing-navbar__link">Kontak</a>
            <a href="{{ route('home') }}#foodcourt-list" class="landing-navbar__link">Temukan Foodcourtmu</a>
        </div>
        <button type="button" class="landing-navbar__toggle" id="landingNavbarToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="landingNavbarMenu">
            <svg class="landing-navbar__toggle-open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
            <svg class="landing-navbar__toggle-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>
        </button>
    </div>
</nav>

@unless($solid ?? false)
<!-- Gradient overlay behind page content (not covering text) -->
<div class="landing-gradient-overlay" id="landingGradientOverlay" aria-hidden="true"></div>
@endunless

<style>
    .landing-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1002;
        height: 72px;
        transition: background-color var(--transition-base), height var(--transition-base), box-shadow var(--transition-base);
        
        /* Default state: transparent so it blends seamlessly with the Discover banner */
        background: transparent;
    }

    .landing-navbar--scrolled {
        height: 64px;
        background: #FFFFFF;
        box-shadow: var(--shadow-sm);
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }

    /* Gradient overlay - sits behind content, not covering text */
    .landing-gradient-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 160px;
        z-index: 0;
        pointer-events: none;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.55) 20%, rgba(0, 0, 0, 0.35) 45%, rgba(0, 0, 0, 0.15) 70%, rgba(0, 0, 0, 0.05) 85%, rgba(0, 0, 0, 0) 100%);
        transition: opacity var(--transition-base), height var(--transition-base);
    }

    .landing-gradient-overlay--hidden {
        opacity: 0;
        height: 0;
    }

    .landing-navbar__container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .landing-navbar__left {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .landing-navbar__right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .landing-navbar__toggle {
        display: none;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        border-radius: var(--radius-md);
    }

    .landing-navbar__toggle-close {
        display: none;
    }

    .landing-navbar.is-menu-open .landing-navbar__toggle-open {
        display: none;
    }

    .landing-navbar.is-menu-open .landing-navbar__toggle-close {
        display: block;
    }

    .landing-navbar--scrolled .landing-navbar__toggle,
    .landing-navbar--solid .landing-navbar__toggle {
        color: #084C61;
    }

    .landing-navbar__link {
        position: relative;
        font-size: 16px;
        font-weight: 600;
        color: #FFFFFF;
        text-decoration: none;
        transition: color var(--transition-fast);
        margin: 16px
    }

    .landing-navbar__link::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -4px;
        height: 2px;
        background: currentColor;
        transform: scaleX(0);
        transition: transform var(--transition-fast);
    }

    .landing-navbar__link:hover {
        color: #34E4EA;
    }

    .landing-navbar__link:hover::after {
        transform: scaleX(1);
    }

    .landing-navbar--scrolled .landing-navbar__link {
        color: #084C61;
    }

    .landing-navbar--scrolled .landing-navbar__link:hover,
    .landing-navbar--solid .landing-navbar__link:hover {
        color: #0077A8;
    }

    .landing-navbar__logo {
        display: flex;
        align-items: center;
        font-weight: 800;
        font-size: 32px;
        letter-spacing: -0.5px;
        text-decoration: none;
        transition: transform var(--transition-fast), font-size var(--transition-base), color var(--transition-base);
        line-height: 1;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: #FFFFFF;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6), 0 1px 3px rgba(0, 0, 0, 0.7);
    }

    .landing-navbar__logo:hover {
        transform: scale(1.02);
    }

    .landing-navbar__logo-flavor {
        color: #00B4D8;
        transition: color var(--transition-fast);
    }

    .landing-navbar__logo-land {
        color: #2EC4B6;
        transition: color var(--transition-fast);
    }

    /* Scrolled state - brand colors on white background */
    .landing-navbar--scrolled .landing-navbar__logo {
        font-size: 24px;
        color: #084C61;
        text-shadow: none;
    }

    .landing-navbar--scrolled .landing-navbar__logo-flavor {
        color: #00B4D8;
    }

    .landing-navbar--scrolled .landing-navbar__logo-land {
        color: #2EC4B6;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .landing-navbar {
            height: 64px;
        }
        
        .landing-navbar__toggle {
            display: inline-flex;
        }

        .landing-navbar__right {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            padding: 6px 16px 12px;
            background: #FFFFFF;
            box-shadow: var(--shadow-md);
            max-height: 0;
            opacity: 0;
            visibility: hidden;
            overflow: hidden;
            transform: translateY(-6px);
            pointer-events: none;
            transition: max-height 250ms ease, opacity 200ms ease, transform 250ms ease, visibility 250ms;
        }

        .landing-navbar.is-menu-open .landing-navbar__right {
            max-height: 320px;
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .landing-navbar__right .landing-navbar__link {
            margin: 0;
            padding: 12px 4px;
            font-size: 15px;
            color: #084C61;
            border-bottom: 1px solid var(--color-border-light);
            opacity: 0;
            transform: translateY(-8px);
            transition: opacity 200ms ease, transform 250ms ease, color var(--transition-fast);
        }

        .landing-navbar.is-menu-open .landing-navbar__right .landing-navbar__link {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stagger: tiap link muncul berurutan saat menu dibuka; delay hilang saat ditutup agar rapat */
        .landing-navbar.is-menu-open .landing-navbar__right .landing-navbar__link:nth-child(2) { transition-delay: 50ms; }
        .landing-navbar.is-menu-open .landing-navbar__right .landing-navbar__link:nth-child(3) { transition-delay: 100ms; }
        .landing-navbar.is-menu-open .landing-navbar__right .landing-navbar__link:nth-child(4) { transition-delay: 150ms; }

        .landing-navbar__right .landing-navbar__link:last-child {
            border-bottom: none;
        }
        
        .landing-navbar--scrolled {
            height: 56px;
        }

        .landing-navbar__container {
            padding: 0 16px;
        }

        .landing-navbar__logo {
            font-size: 28px;
        }

        .landing-navbar--scrolled .landing-navbar__logo {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .landing-navbar__logo {
            font-size: 26px;
        }

        .landing-navbar--scrolled .landing-navbar__logo {
            font-size: 18px;
        }
    }

    /* Solid variant for inner pages (no hero behind the navbar) */
    .landing-navbar--solid,
    .landing-navbar--solid.landing-navbar--scrolled {
        height: 64px;
        background: #FFFFFF;
        box-shadow: var(--shadow-sm);
    }

    .landing-navbar--solid .landing-navbar__link {
        color: #084C61;
    }

    .landing-navbar--solid .landing-navbar__logo {
        font-size: 24px;
        color: #084C61;
        text-shadow: none;
    }

    .landing-navbar--solid .landing-navbar__logo-flavor {
        color: #00B4D8;
    }

    .landing-navbar--solid .landing-navbar__logo-land {
        color: #2EC4B6;
    }

    @media (max-width: 768px) {
        .landing-navbar--solid,
        .landing-navbar--solid.landing-navbar--scrolled {
            height: 56px;
        }

        .landing-navbar--solid .landing-navbar__logo {
            font-size: 20px;
        }
    }
</style>

<script>
    (function() {
        'use strict';
        
        const navbar = document.getElementById('landingNavbar');
        if (!navbar) return;

        const gradientOverlay = document.getElementById('landingGradientOverlay');
        const menuToggle = document.getElementById('landingNavbarToggle');

        const closeMenu = () => {
            navbar.classList.remove('is-menu-open');
            if (menuToggle) {
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        };

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                const isOpen = navbar.classList.toggle('is-menu-open');
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            navbar.querySelectorAll('.landing-navbar__link').forEach((link) => {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });
        }

        let ticking = false;

        function updateNavbar() {
            const scrollY = window.scrollY;
            const isScrolled = scrollY > 20;
            
            if (isScrolled) {
                navbar.classList.add('landing-navbar--scrolled');
                if (gradientOverlay) gradientOverlay.classList.add('landing-gradient-overlay--hidden');
            } else {
                navbar.classList.remove('landing-navbar--scrolled');
                if (gradientOverlay) gradientOverlay.classList.remove('landing-gradient-overlay--hidden');
            }
            
            ticking = false;
        }

        function onScroll() {
            if (!ticking) {
                window.requestAnimationFrame(updateNavbar);
                ticking = true;
            }
        }

        // Initial check
        updateNavbar();

        // Listen for scroll with passive listener for performance
        window.addEventListener('scroll', onScroll, { passive: true });

        // Handle resize to adjust for mobile breakpoint changes
        let resizeTicking = false;
        function onResize() {
            if (!resizeTicking) {
                window.requestAnimationFrame(() => {
                    updateNavbar();
                    resizeTicking = false;
                });
                resizeTicking = true;
            }
        }
        window.addEventListener('resize', onResize, { passive: true });
    })();
</script>