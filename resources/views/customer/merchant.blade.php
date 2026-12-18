@extends('layouts.app')

@section('title', $merchant->name . ' - Court Order')

@push('styles')
<style>
    body {
        background: #FDFEFD;
        padding-top: 64px;
    }

    /* Floating actions: cart sits horizontally beside the order status button */
    .float-actions {
        position: fixed;
        top: 84px;
        right: calc(2rem + 46px + 12px);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
    }

    .float-actions .cart-float {
        position: relative;
        bottom: auto;
        right: auto;
    }

    .back-float {
        position: fixed;
        top: 84px;
        left: 2rem;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        padding: 0;
        border-radius: var(--radius-full);
        background: var(--color-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: background var(--transition-fast), transform var(--transition-fast);
    }

    .back-float:hover {
        background: var(--color-primary-medium);
        transform: scale(1.04);
    }

    .back-float:active,
    .cart-float:active {
        transform: scale(0.92);
    }

    .menu-section {
        margin: 5rem 0 4rem;
    }

    .section-title {
        color: var(--color-primary);
        font-size: 2rem;
        font-weight: 700;
        margin-left: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* ── Menu Grid ────────────────────────── */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
    }

    /* ── Menu Card ────────────────────────── */
    .menu-card {
        background: var(--color-bg-secondary);
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: stretch;
        gap: 0;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.10), 0 1px 3px rgba(0, 0, 0, 0.06);
        transition: box-shadow var(--transition-fast), transform var(--transition-fast);
        cursor: pointer;
        position: relative;
    }

    .menu-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .menu-card:focus-visible {
        outline: 3px solid var(--color-primary-light);
        outline-offset: 2px;
    }

    .menu-card-unavailable {
        opacity: 0.75;
    }

    /* left content area */
    .menu-card-body {
        flex: 1;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }

    .menu-card-top {
        margin-bottom: 8px;
    }

    .menu-card-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .menu-card-desc {
        font-size: 12px;
        color: var(--color-text-muted);
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .menu-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 10px;
    }

    .menu-card-price {
        font-size: 15px;
        font-weight: 700;
        color: var(--color-primary-medium);
    }

    /* add button */
    .btn-add {
        padding: 6px 15px;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-primary-medium);
        background: transparent;
        border: 1.5px solid var(--color-primary-medium);
        border-radius: var(--radius-full);
        cursor: pointer;
        transition: background var(--transition-fast), color var(--transition-fast);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .btn-add:hover {
        background: var(--color-primary-medium);
        color: white;
    }

    .btn-add:focus-visible {
        outline: 3px solid var(--color-primary-light);
        outline-offset: 2px;
    }

    .btn-add-disabled {
        color: var(--color-text-muted);
        border-color: var(--color-border);
        cursor: not-allowed;
        background: transparent;
    }

    .btn-add-disabled:hover {
        background: transparent;
        color: var(--color-text-muted);
    }

    /* right thumbnail */
    .menu-card-thumb {
        flex-shrink: 0;
        width: 110px;
        min-height: 110px;
        height: 120px;
        background: var(--color-bg-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .menu-card-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-card-thumb-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #E0F4F9 0%, var(--color-secondary) 100%);
    }

    /* badges */
    .badge-bestseller {
        position: absolute;
        top: 8px;
        left: 8px;
        background: var(--color-warning);
        color: white;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: var(--radius-full);
        z-index: 2;
        white-space: nowrap;
    }

    .out-of-stock-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-error);
    }

    .out-of-stock-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: color-mix(in srgb, var(--color-error) 25%, transparent);
        z-index: 3;
        pointer-events: none;
    }

    .out-of-stock-overlay span {
        transform: rotate(-18deg);
        background: color-mix(in srgb, var(--color-error) 80%, transparent);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 4px 10px;
        border: 1.5px solid rgba(255, 255, 255, 0.75);
        border-radius: 3px;
        white-space: nowrap;
    }

    /* ── Floating Cart ────────────────────── */
    .cart-float {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 48px;
        height: 48px;
        justify-content: center;
        background: var(--color-primary-medium);
        color: white;
        padding: 0;
        border-radius: var(--radius-full);
        box-shadow: 0 4px 16px rgba(0,105,137,0.35);
        cursor: pointer;
        transition: background var(--transition-fast), transform var(--transition-fast);
        z-index: 1000;
        display: none;
        text-decoration: none;
        align-items: center;
    }

    .cart-float:hover {
        background: var(--color-primary);
        transform: scale(1.04);
    }

    .cart-count {
        position: absolute;
        top: -6px;
        right: -6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        background: white;
        color: var(--color-primary-medium);
        border-radius: var(--radius-full);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        font-size: 11px;
        font-weight: 700;
    }

    /* ── Detail Popup ─────────────────────── */
    .popup-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 220ms ease;
    }

    .popup-backdrop.open {
        opacity: 1;
        pointer-events: auto;
    }

    .popup {
        background: var(--color-bg-secondary);
        border-radius: var(--radius-xl);
        width: 100%;
        max-width: 440px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: var(--shadow-xl);
        transform: translateY(24px) scale(0.97);
        transition: transform 220ms ease, opacity 220ms ease;
        opacity: 0;
    }

    .popup-backdrop.open .popup {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    .popup-image {
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        border-radius: var(--radius-xl) var(--radius-xl) 0 0;
        display: block;
        background: linear-gradient(135deg, #E0F4F9 0%, var(--color-secondary) 100%);
    }

    .popup-image-placeholder {
        width: 100%;
        aspect-ratio: 16 / 9;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #E0F4F9 0%, var(--color-secondary) 100%);
        border-radius: var(--radius-xl) var(--radius-xl) 0 0;
    }

    .popup-body {
        padding: 20px 24px 24px;
    }

    .popup-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 8px;
    }

    .popup-name {
        font-size: 20px;
        font-weight: 700;
        color: var(--color-text-primary);
        line-height: 1.3;
    }

    .popup-close {
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: var(--color-bg-primary);
        border-radius: var(--radius-full);
        cursor: pointer;
        color: var(--color-text-muted);
        transition: background var(--transition-fast), color var(--transition-fast);
        margin-top: 2px;
    }

    .popup-close:hover {
        background: var(--color-border);
        color: var(--color-text-primary);
    }

    .popup-close:focus-visible {
        outline: 3px solid var(--color-primary-light);
        outline-offset: 2px;
    }

    .popup-price {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-primary-medium);
        margin-bottom: 12px;
    }

    .popup-desc {
        font-size: 14px;
        color: var(--color-text-secondary);
        line-height: 1.65;
        margin-bottom: 20px;
    }

    .popup-add-btn {
        width: 100%;
        padding: 14px;
        font-size: 15px;
        font-weight: 700;
        color: white;
        background: var(--color-primary-medium);
        border: none;
        border-radius: var(--radius-full);
        cursor: pointer;
        transition: box-shadow var(--transition-fast), transform var(--transition-fast);
    }

    .popup-add-btn:hover {
        box-shadow: 0 6px 18px rgba(0,105,137,0.3);
        transform: translateY(-1px);
    }

    .popup-add-btn:focus-visible {
        outline: 3px solid var(--color-primary-light);
        outline-offset: 2px;
    }

    .popup-unavailable-label {
        text-align: center;
        font-size: 14px;
        font-weight: 600;
        color: var(--color-error);
        padding: 12px 0 0;
    }

    @media (prefers-reduced-motion: reduce) {
        .popup-backdrop,
        .popup {
            transition: none;
        }
    }

    @media (max-width: 600px) {
        .menu-grid {
            grid-template-columns: 1fr;
        }

        .menu-card-thumb {
            width: 90px;
            min-height: 90px;
        }

        .back-float {
            top: 72px;
            left: 1.25rem;
        }

        .float-actions {
            top: 72px;
            right: calc(1.25rem + 46px + 12px);
        }

        .cart-float {
            width: 44px;
            height: 44px;
        }

        .popup {
            max-width: 100%;
        }
    }

    .cart-toast {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        max-width: min(280px, calc(100vw - 6rem));
        padding: 8px 10px 8px 14px;
        background: var(--color-primary);
        color: white;
        border-radius: var(--radius-full);
        font-size: 13px;
        font-weight: 600;
        box-shadow: var(--shadow-lg);
        z-index: 1000;
    }

    .cart-toast[hidden] {
        display: none;
    }

    .cart-toast-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cart-toast-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        padding: 0;
        border: none;
        border-radius: var(--radius-full);
        background: rgba(255, 255, 255, 0.2);
        color: white;
        font-size: 11px;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
        transition: background var(--transition-fast);
    }

    .cart-toast-close:hover {
        background: rgba(255, 255, 255, 0.35);
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<div class="container">
    <div class="menu-section">
        <h2 class="section-title">
            {{ $merchant->name }}
        </h2>

        <div class="menu-grid" role="list">
            @forelse($merchant->menuItems as $item)
            <div
                class="menu-card {{ !$item->is_available ? 'menu-card-unavailable' : '' }}"
                role="listitem"
                tabindex="0"
                aria-label="Lihat detail {{ $item->name }}"
                onclick="openPopup({{ $item->id }})"
                onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openPopup({{ $item->id }})}"
            >
                <div class="menu-card-body">
                    <div class="menu-card-top">
                        <div class="menu-card-name">{{ $item->name }}</div>
                        @if($item->description)
                            <div class="menu-card-desc">{{ $item->description }}</div>
                        @endif
                    </div>

                    <div class="menu-card-bottom">
                        @if($item->is_available)
                            <span class="menu-card-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            <button
                                class="btn-add"
                                aria-label="Tambah {{ $item->name }} ke keranjang"
                                onclick="event.stopPropagation(); addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, {{ $merchant->id }})"
                            >+ Keranjang</button>
                        @else
                            <span class="out-of-stock-label">Habis</span>
                            <button class="btn-add btn-add-disabled" disabled aria-disabled="true">Tambah</button>
                        @endif
                    </div>
                </div>

                <div class="menu-card-thumb">
                    @if($item->is_bestseller)
                        <span class="badge-bestseller" aria-label="Bestseller">★ Terlaris</span>
                    @endif
                    @if(!$item->is_available)
                        <div class="out-of-stock-overlay" aria-hidden="true"><span>Out of Stock</span></div>
                    @endif
                    @if($item->image)
                        <img src="{{ Storage::disk('uploads')->url($item->image) }}" alt="{{ $item->name }}" loading="lazy" width="110" height="110">
                    @else
                        <div class="menu-card-thumb-placeholder" aria-hidden="true">
                            <img src="{{ asset('icons/Restaurant.svg') }}" alt="" width="40" height="40" style="opacity:0.4;">
                        </div>
                    @endif
                </div>
            </div>
            @empty
                <p style="color: var(--color-text-muted); padding: 2rem 0;">Belum ada menu tersedia.</p>
            @endforelse
        </div>
    </div>
</div>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')

{{-- Floating back + cart --}}
<a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="back-float" aria-label="Kembali" title="Kembali">
    <img src="{{ asset('icons/Back-Button.svg') }}" alt="" width="18" height="18" aria-hidden="true">
</a>

<div class="float-actions">
    <a href="{{ route('customer.checkout') }}?foodcourt_id={{ $foodcourt->id }}" class="cart-float" id="cartFloat" aria-label="Lihat Keranjang" title="Lihat Keranjang">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span class="cart-count" id="cartCount" aria-live="polite">0</span>
    </a>
    <div class="cart-toast" id="cartToast" role="status" aria-live="polite" hidden>
        <span class="cart-toast-text" id="cartToastText"></span>
        <button type="button" class="cart-toast-close" id="cartToastClose" aria-label="Tutup notifikasi">✕</button>
    </div>
</div>

{{-- Item detail popup --}}
<div class="popup-backdrop" id="popupBackdrop" role="dialog" aria-modal="true" aria-labelledby="popupItemName">
    <div class="popup" id="popup">
        <div id="popupImageWrap"></div>
        <div class="popup-body">
            <div class="popup-header">
                <h3 class="popup-name" id="popupItemName"></h3>
                <button class="popup-close" id="popupClose" aria-label="Tutup detail menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="popup-price" id="popupPrice"></div>
            <p class="popup-desc" id="popupDesc"></p>
            <div id="popupAction"></div>
        </div>
    </div>
</div>

@php
    $menuItemsData = $merchant->menuItems->map(fn($i) => [
        'id'           => $i->id,
        'name'         => $i->name,
        'description'  => $i->description,
        'price'        => (float) $i->price,
        'image'        => $i->image ? Storage::disk('uploads')->url($i->image) : null,
        'is_available' => $i->is_available,
        'merchant_id'  => $i->merchant_id,
    ]);
@endphp

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};
    const merchantId  = {{ $merchant->id }};

    // ── Menu data passed from Blade ──────────────────────────
    const menuItems = @json($menuItemsData);

    // ── Cart helpers ─────────────────────────────────────────
    function getCart() {
        return JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem('cart_' + foodcourtId, JSON.stringify(cart));
        updateCartDisplay();
    }

    function addToCart(itemId, itemName, itemPrice, mid) {
        let cart = getCart();
        const existing = cart.find(i => i.id === itemId);
        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push({ id: itemId, name: itemName, price: itemPrice, merchant_id: mid, quantity: 1 });
        }
        saveCart(cart);
        showAddedFeedback(itemName);
    }

    function hideAddedFeedback() {
        const toast = document.getElementById('cartToast');
        if (!toast) { return; }
        clearTimeout(toast._timer);
        toast.hidden = true;
    }

    function showAddedFeedback(name) {
        const toast = document.getElementById('cartToast');
        const text = document.getElementById('cartToastText');
        if (!toast || !text) { return; }
        text.textContent = name + ' ditambahkan';
        toast.hidden = false;
        clearTimeout(toast._timer);
        toast._timer = setTimeout(hideAddedFeedback, 3000);
    }

    document.getElementById('cartToastClose')?.addEventListener('click', hideAddedFeedback);
    document.getElementById('cartFloat')?.addEventListener('click', hideAddedFeedback);
    document.getElementById('active-order-button')?.addEventListener('click', hideAddedFeedback);

    function updateCartDisplay() {
        const cart = getCart();
        const cartFloat = document.getElementById('cartFloat');
        const cartCount = document.getElementById('cartCount');
        const total = cart.reduce((s, i) => s + i.quantity, 0);
        if (total > 0) {
            cartFloat.style.display = 'flex';
            cartCount.textContent = total;
        } else {
            cartFloat.style.display = 'none';
        }
    }

    // ── Item detail popup ────────────────────────────────────
    const backdrop   = document.getElementById('popupBackdrop');
    const closeBtn   = document.getElementById('popupClose');
    let previousFocus = null;

    function openPopup(itemId) {
        const item = menuItems.find(i => i.id === itemId);
        if (!item) { return; }

        // Image
        const wrap = document.getElementById('popupImageWrap');
        if (item.image) {
            wrap.innerHTML = `<img class="popup-image" src="${item.image}" alt="${item.name.replace(/"/g, '&quot;')}" width="440" height="247" fetchpriority="high">`;
        } else {
            wrap.innerHTML = `<div class="popup-image-placeholder" aria-hidden="true"><img src="{{ asset('icons/Restaurant.svg') }}" alt="" width="64" height="64" style="opacity:0.35;"></div>`;
        }

        document.getElementById('popupItemName').textContent = item.name;
        document.getElementById('popupPrice').textContent    = 'Rp ' + item.price.toLocaleString('id-ID');
        document.getElementById('popupDesc').textContent     = item.description || 'Tidak ada deskripsi untuk menu ini.';

        const action = document.getElementById('popupAction');
        if (item.is_available) {
            action.innerHTML = '<button class="popup-add-btn" type="button">Tambah ke Keranjang</button>';
            action.querySelector('.popup-add-btn').addEventListener('click', function () {
                addToCart(item.id, item.name, item.price, item.merchant_id);
                closePopup();
            });
        } else {
            action.innerHTML = `<p class="popup-unavailable-label">Menu ini sedang habis</p>`;
        }

        previousFocus = document.activeElement;
        backdrop.classList.add('open');
        closeBtn.focus();
    }

    function closePopup() {
        backdrop.classList.remove('open');
        if (previousFocus) { previousFocus.focus(); }
    }

    closeBtn.addEventListener('click', closePopup);

    backdrop.addEventListener('click', e => {
        if (e.target === backdrop) { closePopup(); }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && backdrop.classList.contains('open')) { closePopup(); }
    });

    // Init
    updateCartDisplay();
</script>
@endpush
@endsection
