@extends('layouts.foodcourt')

@section('title', 'Dashboard - Admin Food Court')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')
@section('search-placeholder', 'Search dashboard activity...')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Food Court Operations</h2>
        <p>Monitor revenue, live orders, stall activity, and table availability for {{ $foodcourt->name }}.</p>
    </div>
</div>

<div class="sa-kpi-grid">
    <x-foodcourt.stat-card
        label="Total Food Court Income"
        :value="'Rp ' . number_format($totalRevenue, 0, ',', '.')"
        icon="Income"
        tone="primary"
        :meta="'Rp ' . number_format($todayRevenue, 0, ',', '.') . ' paid today'"
    />

    <x-foodcourt.stat-card
        label="Total Orders Today"
        :value="number_format($todayOrders)"
        icon="Order-List"
        tone="accent"
        :meta="number_format($totalOrders) . ' all-time orders · ' . number_format($activeOrders) . ' active now'"
    />

    <x-foodcourt.stat-card
        label="Active Food Stalls / Tenants"
        :value="number_format($activeStalls)"
        icon="Restaurant"
        tone="primary"
        :meta="'of ' . number_format($totalStalls) . ' registered stall(s)'"
    />

    <x-foodcourt.stat-card
        label="Available / Occupied Tables"
        :value="number_format($availableTables) . ' / ' . number_format($occupiedTables)"
        icon="Table"
        tone="accent"
        :meta="number_format($totalTables) . ' total table(s) configured'"
    />
</div>

<div class="sa-dashboard-grid">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Revenue &amp; Order Trends</h3>
                <p class="sa-card-subtitle">Last 7 days of food court activity</p>
            </div>
            <span class="fc-result-chip">
                <x-foodcourt.icon name="Income" :size="14" />
                Rp {{ number_format($weeklyRevenue, 0, ',', '.') }}
            </span>
        </div>

        <div class="sa-card-body">
            <div class="sa-chart-legend">
                <span class="sa-legend-item">
                    <span class="sa-legend-dot sa-legend-dot-primary"></span>
                    Revenue (paid)
                </span>
                <span class="sa-legend-item">
                    <span class="sa-legend-dot sa-legend-dot-accent"></span>
                    Orders
                </span>
            </div>

            <div class="sa-chart" role="img" aria-label="Revenue and order chart for the last seven days">
                @foreach($analytics as $point)
                    <div class="sa-chart-col">
                        <div class="sa-chart-bars">
                            <div
                                class="sa-chart-bar sa-chart-bar-primary"
                                style="height: {{ $point['revenue_height'] }}%;"
                                title="{{ $point['date'] }} - Revenue: Rp {{ number_format($point['revenue'], 0, ',', '.') }}"
                            ></div>
                            <div
                                class="sa-chart-bar sa-chart-bar-accent"
                                style="height: {{ $point['orders_height'] }}%;"
                                title="{{ $point['date'] }} - {{ $point['orders'] }} order(s)"
                            ></div>
                        </div>
                        <span class="sa-chart-label">
                            {{ $point['label'] }}
                            <span>{{ $point['date'] }}</span>
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="sa-chart-summary">
                <div class="sa-chart-summary-item">
                    <span>7-day paid revenue</span>
                    <strong>Rp {{ number_format($weeklyRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="sa-chart-summary-item">
                    <span>7-day orders</span>
                    <strong>{{ number_format($weeklyOrders) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Live Order Feed</h3>
                <p class="sa-card-subtitle">Latest activity across all stalls</p>
            </div>
            <span class="sa-badge is-active">Live</span>
        </div>

        <div class="sa-card-body">
            @if($recentOrders->count() > 0)
                <div class="fc-live-list">
                    @foreach($recentOrders as $order)
                        @php
                            $stallNames = $order->orderItems
                                ->map(fn ($item) => $item->merchant?->name)
                                ->filter()
                                ->unique()
                                ->take(2);
                            $itemCount = $order->orderItems->sum('quantity');
                        @endphp

                        <div class="fc-live-item" data-search-item>
                            <span class="fc-live-icon">
                                <x-foodcourt.icon name="Order-List" :size="18" />
                            </span>

                            <div class="fc-live-body">
                                <div class="fc-live-top">
                                    <div style="min-width: 0;">
                                        <strong>{{ $order->order_number }}</strong>
                                        <small>{{ $order->customer_name }} &middot; Table {{ $order->table_number }}</small>
                                    </div>
                                    <span class="fc-live-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>

                                <div class="fc-live-meta">
                                    <span>
                                        <x-foodcourt.icon name="Time" :size="12" />
                                        {{ $order->created_at->diffForHumans() }}
                                    </span>
                                    <span>
                                        <x-foodcourt.icon name="Restaurant" :size="12" />
                                        {{ $stallNames->isNotEmpty() ? $stallNames->implode(', ') : 'Food court order' }}
                                    </span>
                                    <span>{{ $itemCount }} item(s)</span>
                                    <span class="fc-order-status is-{{ $order->order_status }}">{{ $order->order_status }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="sa-empty">
                    <span class="sa-empty-icon">
                        <x-foodcourt.icon name="Order-List" :size="24" />
                    </span>
                    <strong>No orders yet</strong>
                    <p>New customer orders will appear here in real time.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="sa-card" style="margin-top: 22px;">
    <div class="sa-card-header">
        <div>
            <h3 class="sa-card-title">Recent Stall Orders</h3>
            <p class="sa-card-subtitle">A scannable summary of the latest food court orders by stall.</p>
        </div>
        <a href="{{ route('owner.overview') }}" class="sa-btn sa-btn-secondary sa-btn-sm">
            <x-foodcourt.icon name="Order-List" :size="15" />
            View operations
        </a>
    </div>

    @if($recentOrders->count() > 0)
        <div class="sa-table-wrap">
            <table class="sa-table fc-table" style="min-width: 900px;">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Food Stalls</th>
                        <th>Table</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Placed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        @php
                            $stallNames = $order->orderItems
                                ->map(fn ($item) => $item->merchant?->name)
                                ->filter()
                                ->unique()
                                ->values();
                        @endphp

                        <tr data-search-item>
                            <td>
                                <span class="fc-code">{{ $order->order_number }}</span>
                                <span class="sa-cell-sub">{{ $order->customer_name }}</span>
                            </td>
                            <td>
                                <div class="fc-stall-tags">
                                    @forelse($stallNames->take(3) as $stallName)
                                        <span class="fc-stall-tag">{{ $stallName }}</span>
                                    @empty
                                        <span class="fc-meta-sub">No stall detail</span>
                                    @endforelse
                                    @if($stallNames->count() > 3)
                                        <span class="fc-stall-tag">+{{ $stallNames->count() - 3 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fc-meta">
                                    <x-foodcourt.icon name="Table" :size="14" />
                                    Table {{ $order->table_number }}
                                </span>
                            </td>
                            <td>{{ $order->orderItems->sum('quantity') }} item(s)</td>
                            <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="fc-order-status is-{{ $order->order_status }}">{{ $order->order_status }}</span>
                            </td>
                            <td>
                                <span class="fc-meta">
                                    <x-foodcourt.icon name="Time" :size="14" />
                                    {{ $order->created_at->format('d M, H:i') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="sa-empty">
            <span class="sa-empty-icon">
                <x-foodcourt.icon name="Order-List" :size="26" />
            </span>
            <strong>No stall orders to show</strong>
            <p>Orders placed by customers will be listed here.</p>
        </div>
    @endif
</div>
@endsection
