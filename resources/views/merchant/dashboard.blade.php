@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Home')
@section('page-title', 'Home')
@section('breadcrumb', 'Order masuk hari ini')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>{{ $merchant->name }}</h2>
        <p>{{ auth()->user()->name }} &middot; Admin Foodstall</p>
    </div>
</div>

<div class="sa-kpi-grid">
    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-primary">
            <x-icon name="Income" :size="24" />
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">Rp {{ number_format($balance, 0, ',', '.') }}</span>
            <span class="sa-stat-label">Saldo Foodstall</span>
        </div>
    </div>

    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-primary">
            <x-icon name="Order-List" :size="24" />
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">{{ $todayOrders }}</span>
            <span class="sa-stat-label">Orders Today</span>
        </div>
    </div>

    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-primary">
            <x-icon name="Income" :size="24" />
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
            <span class="sa-stat-label">Today's Foodstall Income</span>
        </div>
    </div>

    <div class="sa-stat-card">
        <div class="sa-stat-icon sa-stat-icon-primary">
            <x-icon name="Time" :size="24" />
        </div>
        <div class="sa-stat-content">
            <span class="sa-stat-value">{{ $activeOrders }}</span>
            <span class="sa-stat-label">Active / Pending Orders</span>
        </div>
    </div>
</div>

<div class="sa-card" id="todays-orders">
    <div class="sa-card-header">
        <div>
            <h2 class="sa-card-title">Order masuk hari ini</h2>
            <p class="sa-card-subtitle">Live order queue for your foodstall.</p>
        </div>
    </div>
    <div class="sa-card-body is-flush">
        @if($recentOrders->count() > 0)
            <div class="sa-order-queue">
                @foreach($recentOrders as $order)
                    @php
                        $orderItems = $order->orderItems;
                        $statuses = $orderItems->pluck('status');
                        $hasPending = $statuses->contains('pending');
                        $hasAccepted = $statuses->contains('accepted');
                        $allCompleted = $orderItems->isNotEmpty() && $statuses->every(fn ($value) => $value === 'completed');
                        $hasProcessing = $statuses->contains('processing');
                        $allAccepted = $orderItems->isNotEmpty() && $statuses->every(fn ($value) => $value === 'accepted');
                        $orderTotal = $orderItems->sum('subtotal');

                        if ($hasPending) {
                            $cardStatusClass = 'sa-badge-order-new';
                            $cardStatusText = 'New';
                        } elseif ($allCompleted) {
                            $cardStatusClass = 'sa-badge-order-completed';
                            $cardStatusText = 'Completed';
                        } elseif ($allAccepted) {
                            $cardStatusClass = 'sa-badge-order-preparing';
                            $cardStatusText = 'Accepted';
                        } else {
                            $cardStatusClass = 'sa-badge-order-preparing';
                            $cardStatusText = 'Preparing';
                        }
                    @endphp
                    <article class="sa-order-card">
                        <div class="sa-order-card-head">
                            <div>
                                <strong class="sa-order-card-id">{{ $order->order_number }}</strong>
                                <div class="sa-order-meta">
                                    <span>
                                        <x-icon name="Table" :size="14" />
                                        Table {{ $order->table_number }}
                                    </span>
                                    <span>
                                        <x-icon name="Time" :size="14" />
                                        {{ $order->created_at->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                            <span class="sa-badge {{ $cardStatusClass }}">{{ $cardStatusText }}</span>
                        </div>

                        <ul class="sa-order-items">
                            @foreach($orderItems as $item)
                                @php
                                    $itemStatusClass = match($item->status) {
                                        'pending' => 'sa-badge-order-new',
                                        'accepted', 'processing' => 'sa-badge-order-preparing',
                                        'completed' => 'sa-badge-order-completed',
                                        default => 'sa-badge-order-new',
                                    };
                                    $itemStatusText = match($item->status) {
                                        'pending' => 'Pending',
                                        'accepted' => 'Accepted',
                                        'processing' => 'Preparing',
                                        'completed' => 'Completed',
                                        default => 'Pending',
                                    };
                                @endphp
                                <li class="sa-order-item">
                                    <span>
                                        <strong>{{ $item->menu_name }}</strong>
                                        <span class="sa-order-item-qty">&times; {{ $item->quantity }}</span>
                                    </span>
                                    <span>
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        <span class="sa-badge {{ $itemStatusClass }}" style="margin-left: 8px;">{{ $itemStatusText }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="sa-order-foot">
                            <div class="sa-order-total">
                                <span>Total</span>
                                <strong>Rp {{ number_format($orderTotal, 0, ',', '.') }}</strong>
                            </div>

                            <div class="sa-order-actions">
                                @if($hasPending)
                                    <form action="{{ route('merchant.orders.bulk-status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="accepted">
                                        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">
                                            <x-icon name="Order-List" :size="15" />
                                            Accept Order
                                        </button>
                                    </form>
                                @elseif($hasAccepted)
                                    <form action="{{ route('merchant.orders.bulk-status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="processing">
                                        <button type="submit" class="sa-btn sa-btn-accent sa-btn-sm">
                                            <x-icon name="Time" :size="15" />
                                            Start Preparing
                                        </button>
                                    </form>
                                @elseif($hasProcessing)
                                    <form action="{{ route('merchant.orders.bulk-status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="sa-btn sa-btn-accent sa-btn-sm">
                                            <x-icon name="Time" :size="15" />
                                            Mark Ready
                                        </button>
                                    </form>
                                @endif
                                @if(in_array($order->order_status, ['pending', 'accepted'], true) && ! $hasProcessing)
                                    <form action="{{ route('merchant.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="sa-btn sa-btn-sm">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="sa-empty">
                <span class="sa-empty-icon">
                    <x-icon name="Order-List" :size="26" />
                </span>
                <strong>No orders yet today</strong>
                <p>New incoming orders will appear here automatically.</p>
            </div>
        @endif
    </div>
</div>
@endsection
