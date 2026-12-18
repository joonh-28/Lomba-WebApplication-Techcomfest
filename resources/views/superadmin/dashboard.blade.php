@extends('layouts.superadmin')

@section('title', 'System Dashboard - Superadmin')
@section('page-title', 'System Dashboard')
@section('breadcrumb', 'System Dashboard')
@section('search-placeholder', 'Search food court activity...')

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Platform Overview</h2>
        <p>Monitor food court performance, order volume, and revenue across the platform.</p>
    </div>

    <div class="sa-actions">
        <a href="{{ route('superadmin.foodcourts.index') }}" class="sa-btn sa-btn-secondary">
            <x-superadmin.icon name="Food-Court" :size="18" />
            Manage Foodcourts
        </a>
        <a href="{{ route('superadmin.banners.index') }}" class="sa-btn sa-btn-secondary">
            <x-superadmin.icon name="photo" :size="18" />
            Manage Banners
        </a>
    </div>
</div>

<div class="sa-kpi-grid">
    <x-superadmin.stat-card
        label="Total Food Courts"
        :value="number_format($totalFoodcourts)"
        icon="Food-Court"
        tone="primary"
        :meta="$totalFoodcourts . ' registered locations'"
    />

    <x-superadmin.stat-card
        label="Total Food Stalls"
        :value="number_format($totalRestaurants)"
        icon="Restaurant"
        tone="accent"
        meta="Active food stalls across all food courts"
    />

    <x-superadmin.stat-card
        label="Total Platform Orders"
        :value="number_format($totalOrders)"
        icon="Order-List"
        tone="primary"
        :meta="number_format($todayOrders) . ' order(s) today'"
    />

    <x-superadmin.stat-card
        label="Total Platform Revenue"
        :value="'Rp ' . number_format($totalRevenue, 0, ',', '.')"
        icon="Income"
        tone="accent"
        :meta="'Rp ' . number_format($todayRevenue, 0, ',', '.') . ' paid today'"
    />
</div>

<div class="sa-dashboard-grid">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Revenue &amp; Order Analytics</h3>
                <p class="sa-card-subtitle">Last 7 days of platform activity</p>
            </div>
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
                <h3 class="sa-card-title">Recent Food Courts Activity</h3>
                <p class="sa-card-subtitle">Latest food courts and their activity</p>
            </div>
            <a href="{{ route('superadmin.foodcourts.index') }}" class="sa-btn sa-btn-secondary sa-btn-sm">View all</a>
        </div>

        <div class="sa-card-body">
            @if($recentFoodcourts->count() > 0)
                <div class="sa-activity-list">
                    @foreach($recentFoodcourts as $foodcourt)
                        <div class="sa-activity-item" data-search-item>
                            <span class="sa-activity-thumb">
                                @if($foodcourt->banner_image)
                                    <img src="{{ Storage::disk('uploads')->url($foodcourt->banner_image) }}" alt="{{ $foodcourt->name }}">
                                @else
                                    <x-superadmin.icon name="Food-Court" :size="20" />
                                @endif
                            </span>

                            <div class="sa-activity-body">
                                <div class="sa-activity-top">
                                    <div style="min-width: 0;">
                                        <strong>{{ $foodcourt->name }}</strong>
                                        <small>{{ $foodcourt->location }}</small>
                                    </div>
                                    <span class="sa-badge {{ $foodcourt->is_active ? 'is-active' : 'is-inactive' }}">
                                        {{ $foodcourt->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                                <div class="sa-activity-meta">
                                    <span>
                                        <x-superadmin.icon name="Restaurant" :size="13" />
                                        {{ $foodcourt->merchants_count }} food stall{{ $foodcourt->merchants_count === 1 ? '' : 's' }}
                                    </span>
                                    <span>
                                        <x-superadmin.icon name="Order-List" :size="13" />
                                        {{ $foodcourt->orders_count }} orders
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="sa-empty">
                    <span class="sa-empty-icon">
                        <x-superadmin.icon name="Food-Court" :size="24" />
                    </span>
                    <strong>No food court activity yet</strong>
                    <p>New food courts and orders will appear here.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
