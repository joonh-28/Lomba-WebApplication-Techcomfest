@extends('layouts.app')

@section('title', $foodcourt->name . ' - Court Order')

@push('styles')
<style>
    body {
        background: #FDFEFD;
        padding-top: 64px;
    }

    .footer {
        background: #EAEBED;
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

    .restaurant-section {
        margin: 5rem 0 4rem;
        padding-bottom: 2rem;
    }

    .section-title {
        color: var(--color-primary);
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
    }

    /* ── Restaurant Grid ──────────────────── */
    .merchants-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    /* ── Restaurant Card ──────────────────── */
    .merchant-card {
        background: var(--color-bg-secondary);
        border-radius: var(--radius-md);
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.10), 0 1px 3px rgba(0, 0, 0, 0.06);
        transition: box-shadow var(--transition-fast), transform var(--transition-fast);
        position: relative;
        text-decoration: none;
        color: inherit;
    }

    .merchant-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .merchant-card:focus-visible {
        outline: 3px solid var(--color-primary-light);
        outline-offset: 2px;
    }

    /* cover photo */
    .merchant-cover {
        position: relative;
        height: 190px;
        border-radius: var(--radius-sm);
        background: var(--color-bg-tertiary);
        overflow: hidden;
    }

    .merchant-cover > img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: var(--radius-sm);
    }

    .merchant-cover-placeholder {
        width: 100%;
        height: 100%;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #E0F4F9 0%, var(--color-secondary) 100%);
    }

    /* card text */
    .merchant-card-body {
        padding: 12px 8px 6px;
        min-width: 0;
    }

    .merchant-name {
        font-size: 18px;
        font-weight: 600;
        color: var(--color-text-primary);
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .merchant-desc {
        font-size: 14px;
        color: var(--color-text-muted);
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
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

    @media (max-width: 1024px) {
        .merchants-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .merchants-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .restaurant-section {
            margin: 3rem 0 3rem;
        }

        .section-title {
            font-size: 24px;
            margin-bottom: 1.25rem;
        }

        .merchant-cover {
            height: 120px;
        }

        .merchant-card-body {
            padding: 10px 6px 4px;
        }

        .merchant-name {
            font-size: 15px;
        }

        .merchant-desc {
            font-size: 12px;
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
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<div class="container">
    <div class="restaurant-section">
        <h2 class="section-title">Pilih Restoranmu</h2>

        <div class="merchants-grid">
            @forelse($foodcourt->merchants as $merchant)
            @php($cover = $merchant->logo)
            <a href="{{ route('customer.merchant', [$foodcourt->id, $merchant->id]) }}" class="merchant-card">
                <div class="merchant-cover">
                    @if($cover)
                        <img src="{{ Storage::disk('uploads')->url($cover) }}" alt="{{ $merchant->name }}" loading="lazy" style="object-position: {{ $merchant->logo_position ?? '50% 50%' }}; transform: translate({{ $merchant->logo_offset ?? '0% 0%' }}) scale({{ ($merchant->logo_zoom ?? 100) / 100 }});">
                    @else
                        <div class="merchant-cover-placeholder" aria-hidden="true">
                            <img src="{{ asset('icons/Restaurant.svg') }}" alt="" width="48" height="48" style="opacity:0.45;">
                        </div>
                    @endif
                </div>

                <div class="merchant-card-body">
                    <div class="merchant-name">{{ $merchant->name }}</div>
                    @if($merchant->description)
                        <div class="merchant-desc">{{ Str::limit($merchant->description, 80) }}</div>
                    @endif
                </div>
            </a>
            @empty
                <p style="color: var(--color-text-muted); padding: 2rem 0;">No restaurants available in this food court yet.</p>
            @endforelse
        </div>
    </div>
</div>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')

<a href="{{ route('home') }}" class="back-float" aria-label="Kembali" title="Kembali">
    <img src="{{ asset('icons/Back-Button.svg') }}" alt="" width="18" height="18" aria-hidden="true">
</a>

<div class="float-actions">
    <div class="cart-float" id="cartFloat" role="button" tabindex="0" aria-label="Lihat Keranjang" title="Lihat Keranjang" onclick="goToCheckout()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();goToCheckout();}">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span class="cart-count" id="cartCount" aria-live="polite">0</span>
    </div>
</div>

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};

    function updateCartDisplay() {
        const cart = JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
        const cartFloat = document.getElementById('cartFloat');
        const cartCount = document.getElementById('cartCount');

        if (cart.length > 0) {
            cartFloat.style.display = 'flex';
            cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        } else {
            cartFloat.style.display = 'none';
        }
    }

    function goToCheckout() {
        window.location.href = '{{ route("customer.checkout") }}?foodcourt_id=' + foodcourtId;
    }

    // Update cart display on page load
    updateCartDisplay();
</script>
@endpush
@endsection
