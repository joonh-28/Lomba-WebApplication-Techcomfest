@extends('layouts.foodcourt')

@section('title', 'Food Court Overview - Admin Food Court')
@section('page-title', 'Food Court Overview')
@section('breadcrumb', 'Food court overview')
@section('search-placeholder', 'Search overview details...')

@php
    $openTime = $foodcourt->open_time ? substr((string) $foodcourt->open_time, 0, 5) : null;
    $closeTime = $foodcourt->close_time ? substr((string) $foodcourt->close_time, 0, 5) : null;
    $occupancy = $totalTables > 0 ? min(100, round(($occupiedTables / $totalTables) * 100)) : 0;
@endphp

@section('content')
<div class="sa-page-head">
    <div>
        <h2>Food Court Overview</h2>
        <p>Your public-facing identity, operating capacity, and tenant performance in one place.</p>
    </div>
</div>

<section class="fc-hero" data-search-item>
    <div class="fc-hero-media">
        @if($foodcourt->banner_image)
            <img src="{{ Storage::disk('uploads')->url($foodcourt->banner_image) }}" alt="{{ $foodcourt->name }} cover photo">
        @else
            <span class="fc-hero-fallback">
                <x-foodcourt.icon name="photo" :size="40" />
                <span>Cover photo not uploaded</span>
            </span>
        @endif
        <span class="fc-hero-status">
            <span class="fc-status-pill {{ $foodcourt->is_active ? 'is-active' : 'is-inactive' }}">
                {{ $foodcourt->is_active ? 'Open' : 'Closed' }}
            </span>
        </span>
    </div>

    <div class="fc-hero-body">
        <span class="fc-hero-loc">
            <x-foodcourt.icon name="Location" :size="16" />
            {{ $foodcourt->location }}
        </span>

        <h2 class="fc-hero-title">{{ $foodcourt->name }}</h2>

        <p class="fc-hero-copy">
            {{ $foodcourt->description ?: 'Add a short description so customers know what makes this food court special.' }}
        </p>

        <div class="fc-hero-meta">
            <div class="fc-hero-meta-item">
                <x-foodcourt.icon name="Location" :size="18" />
                <span>
                    <small>Address</small>
                    <strong>{{ $foodcourt->address ?: 'Address not set' }}</strong>
                </span>
            </div>

            <div class="fc-hero-meta-item">
                <x-foodcourt.icon name="Time" :size="18" />
                <span>
                    <small>Operating hours</small>
                    <strong>{{ $openTime && $closeTime ? $openTime . ' – ' . $closeTime . ' daily' : 'Hours not set' }}</strong>
                </span>
            </div>

            <div class="fc-hero-meta-item">
                <x-foodcourt.icon name="Table" :size="18" />
                <span>
                    <small>Table capacity</small>
                    <strong>{{ number_format($totalTables) }} table(s)</strong>
                </span>
            </div>

            <div class="fc-hero-meta-item">
                <x-foodcourt.icon name="Restaurant" :size="18" />
                <span>
                    <small>Food stalls</small>
                    <strong>{{ number_format($activeStalls) }} active of {{ number_format($totalStalls) }}</strong>
                </span>
            </div>
        </div>
    </div>
</section>

<div class="fc-overview-grid">
    <div class="sa-card" data-search-item>
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Table Capacity &amp; QR Tables</h3>
                <p class="sa-card-subtitle">Live occupancy from active customer orders today.</p>
            </div>
            <span class="fc-result-chip">
                <x-foodcourt.icon name="Table" :size="14" />
                {{ number_format($occupiedTables) }} occupied
            </span>
        </div>

        <div class="sa-card-body">
            @if($totalTables > 0)
                <div class="fc-capacity-head">
                    <div>
                        <span class="fc-capacity-value">{{ number_format($availableTables) }} <span>available</span></span>
                    </div>
                    <span class="sa-badge is-plain">{{ $occupancy }}% occupancy</span>
                </div>

                <div class="fc-progress" role="img" aria-label="{{ $occupancy }}% of tables occupied">
                    <div class="fc-progress-bar" style="width: {{ $occupancy }}%;"></div>
                </div>

                <div class="fc-capacity-legend">
                    <span>
                        <span class="fc-legend-swatch is-occupied"></span>
                        Occupied ({{ number_format($occupiedTables) }})
                    </span>
                    <span>
                        <span class="fc-legend-swatch is-available"></span>
                        Available ({{ number_format($availableTables) }})
                    </span>
                    <span>
                        <x-foodcourt.icon name="Table" :size="13" />
                        {{ number_format($totalTables) }} QR tables
                    </span>
                </div>

                <div class="fc-table-grid" aria-label="Table availability overview">
                    @for($table = 1; $table <= $totalTables; $table++)
                        @php
                            $isOccupied = $occupiedTableNumbers->contains(fn ($number) => (string) $number === (string) $table);
                        @endphp
                        <div class="fc-table-tile {{ $isOccupied ? 'is-occupied' : '' }}">
                            <strong>{{ $table }}</strong>
                            <span>{{ $isOccupied ? 'Busy' : 'Open' }}</span>
                        </div>
                    @endfor
                </div>
            @else
                <div class="sa-empty">
                    <span class="sa-empty-icon">
                        <x-foodcourt.icon name="Table" :size="24" />
                    </span>
                    <strong>No tables configured</strong>
                    <p>Add your table capacity from Food court information settings.</p>
                    <div style="margin-top: 16px;">
                        <a href="{{ route('owner.foodcourt.edit') }}" class="sa-btn sa-btn-primary">Set table capacity</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="sa-card" data-search-item>
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Top Performing Food Stalls</h3>
                <p class="sa-card-subtitle">Paid revenue across the last 7 days.</p>
            </div>
            <a href="{{ route('owner.merchants.index') }}" class="sa-btn sa-btn-secondary sa-btn-sm">View all</a>
        </div>

        <div class="sa-card-body">
            @if($topStalls->count() > 0)
                <div class="fc-performer-list">
                    @foreach($topStalls as $index => $stall)
                        <div class="fc-performer">
                            <span class="fc-performer-rank">{{ $index + 1 }}</span>
                            <span class="fc-performer-thumb">
                                @if($stall->logo)
                                    <img src="{{ Storage::disk('uploads')->url($stall->logo) }}" alt="{{ $stall->name }}">
                                @else
                                    <x-foodcourt.icon name="Restaurant" :size="18" />
                                @endif
                            </span>
                            <span class="fc-performer-copy">
                                <strong>{{ $stall->name }}</strong>
                                <small>{{ number_format($stall->orders_count) }} order(s) in 7 days</small>
                            </span>
                            <span class="fc-performer-amount">
                                <strong>Rp {{ number_format($stall->revenue, 0, ',', '.') }}</strong>
                                <small>paid revenue</small>
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="sa-empty">
                    <span class="sa-empty-icon">
                        <x-foodcourt.icon name="Restaurant" :size="24" />
                    </span>
                    <strong>No food stalls registered</strong>
                    <p>Add your first tenant to start monitoring performance.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
