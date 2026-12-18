@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan - FlavorLand')

@push('styles')
<style>
    body {
        background: #FFFFFF;
        padding-top: 64px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .track-page {
        flex: 1;
        width: 100%;
        max-width: 1120px;
        margin: 0 auto;
        padding: 48px 24px 72px;
    }

    .track-pagebar {
        margin-bottom: 24px;
    }

    .track-pagebar h1 {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--color-text-primary);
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

    .back-float:active {
        transform: scale(0.92);
    }

    .track-grid {
        display: grid;
        grid-template-columns: 1fr 420px;
        align-items: start;
        gap: 24px;
    }

    .checkout-panel {
        background: var(--color-bg-secondary);
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-xl);
        padding: 28px;
        box-shadow: var(--shadow-sm);
    }

    .invoice-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 16px;
        margin-bottom: 8px;
        border-bottom: 1px solid var(--color-border-light);
    }

    .invoice-number {
        font-size: 16px;
        font-weight: 700;
        color: var(--color-text-primary);
    }

    .invoice-date {
        font-size: 13px;
        color: var(--color-text-muted);
        margin-top: 2px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 10px 0;
        font-size: 14px;
        color: var(--color-text-primary);
    }

    .info-label {
        font-weight: 600;
        color: var(--color-text-muted);
    }

    .invoice-items {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--color-border-light);
    }

    .invoice-items h3 {
        font-size: 15px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 12px;
    }

    .invoice-item {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid var(--color-border-light);
    }

    .invoice-item:last-child {
        border-bottom: none;
    }

    .invoice-item-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--color-text-primary);
    }

    .invoice-item-meta {
        font-size: 12px;
        color: var(--color-text-muted);
        margin-top: 2px;
    }

    .invoice-item-price {
        text-align: right;
        font-size: 13px;
        color: var(--color-text-secondary);
        white-space: nowrap;
    }

    .invoice-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--color-border-light);
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-primary);
    }

    .status-section h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 16px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: var(--radius-full);
        background: #ECFDF5;
        color: #065F46;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pill.is-accent {
        background: #FEF3C7;
        color: #92400E;
    }

    .status-pill.is-cancelled {
        background: #FEF2F2;
        color: #991B1B;
    }

    .merchant-order-card {
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-lg);
        padding: 14px 16px;
        margin-top: 12px;
        background: var(--color-bg-tertiary);
    }

    .merchant-name-header {
        font-size: 14px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 8px;
    }

    .item-status-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 6px 0;
        font-size: 13px;
        color: var(--color-text-secondary);
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-secondary {
        background: #FFFFFF;
        color: var(--color-primary);
        border: 1px solid var(--color-border);
    }

    .btn-secondary:hover {
        background: var(--color-bg-tertiary);
        border-color: var(--color-primary-light);
    }

    .footer {
        background: #EAEBED;
    }

    @media (max-width: 900px) {
        .track-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        body {
            padding-top: 56px;
        }

        .track-page {
            padding: 40px 16px 48px;
        }

        .back-float {
            top: 72px;
            left: 1.25rem;
        }

        .track-pagebar h1 {
            font-size: 24px;
        }

        .checkout-panel {
            padding: 20px;
        }

        .info-row,
        .item-status-row {
            gap: 10px;
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<main class="track-page">
    <header class="track-pagebar">
        <h1>Konfirmasi Pesanan</h1>
    </header>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="track-grid">
        <div class="checkout-panel">
            <div class="invoice-head">
                <div>
                    <div class="invoice-number">Invoice #{{ $order->order_number }}</div>
                    <div class="invoice-date">{{ $order->created_at->format('d F Y, H:i') }}</div>
                </div>
                <span class="status-pill {{ $order->order_status === 'cancelled' ? 'is-cancelled' : '' }}">
                    {{ $order->order_status === 'cancelled' ? 'Dibatalkan' : 'Aktif' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Nama pemesan</span>
                <span>{{ $order->customer_name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Nomor meja</span>
                <span>{{ $order->table_number }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Nomor telepon</span>
                <span>{{ $order->phone_number }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Food court</span>
                <span>{{ $order->foodcourt->name }}</span>
            </div>

            <div class="invoice-items">
                <h3>Item Pesanan</h3>

                @foreach ($order->orderItems as $item)
                    <div class="invoice-item">
                        <div>
                            <div class="invoice-item-name">{{ $item->menu_name }}</div>
                            <div class="invoice-item-meta">{{ $item->merchant->name }}</div>
                        </div>
                        <div class="invoice-item-price">
                            <div>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            <div>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="invoice-total">
                <span>Total pembayaran</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>

            <div class="info-row" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--color-border-light);">
                <span class="info-label">Status pembayaran</span>
                <span class="status-pill {{ $order->payment_status === 'paid' ? '' : 'is-accent' }}">
                    {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum dibayar' }}
                </span>
            </div>
        </div>

        <aside class="checkout-panel status-section">
            <h3>Status Pesanan</h3>

            @if ($order->order_status === 'cancelled')
                <span class="status-pill is-cancelled">Pesanan dibatalkan</span>
            @else
                @if ($order->order_status === 'pending')
                    <form action="{{ route('customer.order.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')" style="margin-bottom: 14px;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-secondary">Batalkan Pesanan</button>
                    </form>
                @else
                    <p style="font-size: 13px; color: var(--color-text-muted); margin-bottom: 12px;">Pesanan sudah diproses. Hubungi gerai bila ada kendala.</p>
                @endif
            @endif

            @php
                $groupedItems = $order->orderItems->groupBy('merchant_id');
                $statusLabels = [
                    'pending' => 'Menunggu konfirmasi',
                    'accepted' => 'Diterima',
                    'processing' => 'Sedang disiapkan',
                    'completed' => 'Siap diantarkan',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp

            @foreach ($groupedItems as $merchantId => $items)
                @php
                    $merchant = $items->first()->merchant;
                @endphp

                <div class="merchant-order-card">
                    <div class="merchant-name-header">{{ $merchant->name }}</div>

                    @foreach ($items as $item)
                        @php
                            $itemStatus = $order->order_status === 'cancelled' ? 'cancelled' : $item->status;
                        @endphp
                        <div class="item-status-row">
                            <span>{{ $item->menu_name }} ({{ $item->quantity }}x)</span>
                            <span class="status-pill {{ $itemStatus === 'cancelled' ? 'is-cancelled' : ($itemStatus === 'completed' ? '' : 'is-accent') }}">
                                {{ $statusLabels[$itemStatus] ?? $itemStatus }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </aside>
    </div>

    <div class="action-buttons">
        <a href="{{ route('customer.foodcourt', $order->foodcourt_id) }}" class="btn btn-primary">Pesan Lagi</a>
        <button type="button" onclick="window.print()" class="btn btn-secondary">Cetak Invoice</button>
    </div>
</main>
</div>

<a href="{{ route('home') }}" class="back-float" aria-label="Kembali" title="Kembali">
    <img src="{{ asset('icons/Back-Button.svg') }}" alt="" width="18" height="18" aria-hidden="true">
</a>

@include('partials.landing-footer')
@include('partials.footer-reveal')
@endsection

@push('scripts')
<script>
    // Clear the cart only on the redirect right after payment, never on cancel or status refreshes.
    @if (session('payment_paid'))
    const foodcourtId = {{ $order->foodcourt_id }};
    localStorage.removeItem('cart_' + foodcourtId);
    @endif

    // Track every order still in progress, newest first.
    const orderNumber = @json($order->order_number);
    const activeOrderNumbers = JSON.parse(localStorage.getItem('active_order_numbers') || '[]')
        .filter(number => number !== orderNumber);
    activeOrderNumbers.unshift(orderNumber);
    localStorage.setItem('active_order_numbers', JSON.stringify(activeOrderNumbers.slice(0, 20)));
    localStorage.removeItem('active_order_number');

    // Refresh status while the order is still in progress, then stop so an open tab cannot wipe a new cart.
    setTimeout(() => {
        fetch(@json(route('customer.order.status', $order->order_number)))
            .then(response => response.ok ? response.json() : { active: false })
            .then(data => {
                if (data.active) {
                    location.reload();
                }
            })
            .catch(() => {});
    }, 10000);
</script>
@endpush
