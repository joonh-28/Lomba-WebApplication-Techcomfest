@push('styles')
<style>
    /* Footer reveal: content scrolls over a fixed footer (only armed when JS is present) */
    .js-footer-reveal .page-content {
        position: relative;
        z-index: 1;
        min-height: 100vh;
        background: inherit;
        margin-bottom: var(--footer-height, 0px);
    }

    .js-footer-reveal .footer {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        margin-top: 0;
    }

    @media (prefers-reduced-motion: reduce) {
        html {
            scroll-behavior: auto;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        'use strict';

        const footer = document.querySelector('.footer');
        if (! footer) {
            return;
        }

        const root = document.documentElement;
        const syncFooterHeight = () => {
            root.style.setProperty('--footer-height', `${footer.offsetHeight}px`);
        };

        root.classList.add('js-footer-reveal');
        syncFooterHeight();

        if ('ResizeObserver' in window) {
            new ResizeObserver(syncFooterHeight).observe(footer);
        } else {
            window.addEventListener('resize', syncFooterHeight);
        }
    })();
</script>
@endpush
