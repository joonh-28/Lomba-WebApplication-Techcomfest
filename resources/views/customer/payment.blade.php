@extends('layouts.app')

@section('title', 'Pembayaran - Court Order')

@push('styles')
<style>
    body {
        background: #FDFEFD;
        padding-top: 64px;
    }

    .payment-container {
        max-width: 640px;
        margin: 2rem auto;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }

    .simulation-notice {
        background: #FEF3C7;
        color: #92400E;
        border: 1px solid #FDE68A;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .payment-card {
        background: #FFFFFF;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        margin-bottom: 1.5rem;
    }

    .invoice-number {
        font-size: 1.15rem;
        font-weight: bold;
        color: var(--color-primary);
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--color-light);
    }

    .info-label {
        font-weight: 600;
        color: #666;
    }

    .total-amount {
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--color-primary);
        text-align: right;
    }

    .va-box {
        margin: 1.5rem 0;
        padding: 1.25rem;
        border: 2px dashed var(--color-primary);
        border-radius: 12px;
        text-align: center;
    }

    .va-label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .va-number {
        font-size: 1.5rem;
        font-weight: bold;
        letter-spacing: 0.1em;
        color: var(--color-primary);
        margin-top: 0.35rem;
    }

    .split-title {
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 0.5rem;
    }

    .split-note {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 0.75rem;
    }

    .split-row {
        display: flex;
        justify-content: space-between;
        padding: 0.6rem 0;
        border-top: 1px solid var(--color-light);
    }

    .pay-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .pay-actions .btn {
        width: 100%;
        padding: 14px;
        font-size: 1rem;
    }

    .alert {
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }

    .alert-error {
        background: #FEF2F2;
        color: #991B1B;
        border: 1px solid #FECACA;
    }

    @media (max-width: 600px) {
        body {
            padding-top: 56px;
        }

        .payment-container {
            margin: 1.25rem auto;
        }

        .page-title {
            font-size: 1.4rem;
            padding-left: 0;
        }

        .payment-card {
            padding: 1.25rem;
        }

        .info-row,
        .split-row {
            gap: 12px;
            flex-wrap: wrap;
        }

        .va-number {
            font-size: 1.15rem;
            letter-spacing: 0.05em;
            overflow-wrap: anywhere;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<div class="container">
    <div class="payment-container">
        <h1 class="page-title">Pembayaran</h1>

        <div class="simulation-notice">
            Mode simulasi pembayaran. Tidak ada uang sungguhan yang diproses pada halaman ini.
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="payment-card">
            <div class="invoice-number">Invoice #{{ $order->order_number }}</div>
            <div style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">
                {{ $order->customer_name }} &middot; Table {{ $order->table_number }}
            </div>

            @if($order->payment_status === 'paid')
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span style="color: var(--color-success); font-weight: bold;">✓ Sudah dibayar</span>
                </div>
                <div class="total-amount" style="margin-top: 1.5rem;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                <a href="{{ route('customer.order.track', $order->order_number) }}" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 14px;">
                    Lihat Status Pesanan
                </a>
            @elseif($order->order_status === 'cancelled')
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span style="color: var(--color-error); font-weight: bold;">✕ Pesanan dibatalkan</span>
                </div>
            @else
                <div class="info-row">
                    <span class="info-label">Total Tagihan</span>
                    <span class="total-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>

                <div class="va-box">
                    <div class="va-label">Virtual Account (simulasi)</div>
                    <div class="va-number">{{ implode(' ', str_split((string) (880000000000 + $order->id), 4)) }}</div>
                </div>

                <div class="split-title">Pembagian otomatis ke foodstall</div>
                <div class="split-note">Pembayaran satu kali ini langsung dibagi sesuai pesanan tiap foodstall.</div>
                @foreach($order->orderItems->groupBy('merchant_id') as $items)
                    <div class="split-row">
                        <span>{{ $items->first()->merchant?->name }}</span>
                        <strong>Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}</strong>
                    </div>
                @endforeach

                <div class="pay-actions" style="margin-top: 1.5rem;">
                    <form action="{{ route('customer.order.payment.process', $order->order_number) }}" method="POST">
                        @csrf
                        <input type="hidden" name="result" value="paid">
                        <button type="submit" class="btn btn-primary">Simulasikan Pembayaran Berhasil</button>
                    </form>
                    <form action="{{ route('customer.order.payment.process', $order->order_number) }}" method="POST">
                        @csrf
                        <input type="hidden" name="result" value="failed">
                        <button type="submit" class="btn btn-secondary">Batalkan Pesanan</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
</div>

@include('partials.landing-footer')
@include('partials.footer-reveal')

@push('scripts')
<script>
    // The order is created, so the cart is no longer needed once the payment page loads.
    localStorage.removeItem('cart_' + {{ $order->foodcourt_id }});
</script>
@endpush
@endsection
