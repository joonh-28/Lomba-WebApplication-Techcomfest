@extends('layouts.merchant')

@section('title', 'Admin Foodstall - Order Management')
@section('page-title', 'Order management')
@section('breadcrumb', 'Order')

@section('content')
<div class="sa-card" style="margin-bottom: 24px;">
    <form method="GET" action="{{ route('merchant.orders') }}" class="sa-filter-bar">
        <div class="sa-filter-field" style="flex: 1 1 220px; min-width: 0;">
            <label for="orderSearch">Search Order</label>
            <div class="sa-search" style="width: 100%; background: var(--sa-surface); border: 1px solid var(--sa-border);">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                <input type="search" id="orderSearch" name="q" value="{{ $search }}" placeholder="Order ID, customer, or table..." autocomplete="off" style="width: 100%; padding-left: 0;">
            </div>
        </div>

        <div class="sa-filter-field" style="flex: 1 1 260px; min-width: 0;">
            <label>Status</label>
            <div class="sa-pills">
                <a href="{{ route('merchant.orders', array_filter(['q' => $search])) }}" class="sa-pill {{ $status === '' ? 'is-active' : '' }}">All</a>
                <a href="{{ route('merchant.orders', array_filter(['q' => $search, 'status' => 'pending'])) }}" class="sa-pill {{ $status === 'pending' ? 'is-active' : '' }}">Pending</a>
                <a href="{{ route('merchant.orders', array_filter(['q' => $search, 'status' => 'preparing'])) }}" class="sa-pill {{ $status === 'preparing' ? 'is-active' : '' }}">Preparing</a>
                <a href="{{ route('merchant.orders', array_filter(['q' => $search, 'status' => 'completed'])) }}" class="sa-pill {{ $status === 'completed' ? 'is-active' : '' }}">Completed</a>
                <a href="{{ route('merchant.orders', array_filter(['q' => $search, 'status' => 'cancelled'])) }}" class="sa-pill {{ $status === 'cancelled' ? 'is-active' : '' }}">Cancelled</a>
            </div>
        </div>
    </form>
</div>

<div class="sa-card">
    <div class="sa-card-header">
        <div>
            <h2 class="sa-card-title">Orders</h2>
            <p class="sa-card-subtitle">{{ $orders->total() }} {{ $orders->total() === 1 ? 'order' : 'orders' }} found</p>
        </div>
    </div>
    <div class="sa-card-body is-flush">
        @if($orders->count() > 0)
        <div class="sa-table-wrap">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Time</th>
                        <th>Table</th>
                        <th>Items Summary</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        @php
                            $items = $order->orderItems;
                            $statuses = $items->pluck('status');
                            $isCancelled = $order->order_status === 'cancelled';
                            $hasPending = $statuses->contains('pending');
                            $hasAccepted = $statuses->contains('accepted');
                            $hasProcessing = $statuses->contains('processing');
                            $allCompleted = $items->isNotEmpty() && $statuses->every(fn ($value) => $value === 'completed');
                            $orderTotal = $items->sum('subtotal');

                            if ($isCancelled) {
                                $statusClass = 'sa-badge-order-cancelled';
                                $statusText = 'Cancelled';
                            } elseif ($hasPending) {
                                $statusClass = 'sa-badge-order-new';
                                $statusText = 'Pending';
                            } elseif ($allCompleted) {
                                $statusClass = 'sa-badge-order-completed';
                                $statusText = 'Completed';
                            } else {
                                $statusClass = 'sa-badge-order-preparing';
                                $statusText = 'Preparing';
                            }
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                                <span class="sa-cell-sub">{{ $order->customer_name }}</span>
                            </td>
                            <td>
                                <span class="sa-meta-inline">
                                    <x-icon name="Time" :size="14" />
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </span>
                            </td>
                            <td>
                                <span class="sa-badge is-plain">
                                    <x-icon name="Table" :size="12" />
                                    {{ $order->table_number }}
                                </span>
                            </td>
                            <td>
                                <div style="display: grid; gap: 2px;">
                                    @foreach($items as $item)
                                        <span>{{ $item->menu_name }} ({{ $item->quantity }}x)</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="sa-meta-inline">
                                    <x-icon name="Income" :size="14" />
                                    Rp {{ number_format($orderTotal, 0, ',', '.') }}
                                </span>
                            </td>
                            <td><span class="sa-badge {{ $statusClass }}">{{ $statusText }}</span></td>
                            <td>
                                @if(! $isCancelled && ! $allCompleted)
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        @if($hasPending)
                                            <form action="{{ route('merchant.orders.bulk-status', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="accepted">
                                                <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Accept Order</button>
                                            </form>
                                        @elseif($hasAccepted)
                                            <form action="{{ route('merchant.orders.bulk-status', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="processing">
                                                <button type="submit" class="sa-btn sa-btn-accent sa-btn-sm">Start Preparing</button>
                                            </form>
                                        @elseif($hasProcessing)
                                            <form action="{{ route('merchant.orders.bulk-status', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="sa-btn sa-btn-accent sa-btn-sm">Mark Ready</button>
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
                                @else
                                    <span class="sa-cell-sub">No action needed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sa-pagination">
            {{ $orders->links() }}
        </div>
        @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-icon name="Order-List" :size="26" />
            </span>
            <strong>No orders found</strong>
            <p>Try a different search term or status filter.</p>
        </div>
        @endif
    </div>
</div>
@endsection
