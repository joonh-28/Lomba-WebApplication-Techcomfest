@php
    $foodcourt = auth()->user()->foodcourt;
@endphp

<header class="sa-topbar">
    <div class="sa-topbar-left">
        <button type="button" class="sa-menu-btn" id="saMenuBtn" aria-label="Open navigation" aria-expanded="false" aria-controls="saSidebar">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M4 6h16" />
                <path d="M4 12h16" />
                <path d="M4 18h16" />
            </svg>
        </button>

        <div class="sa-heading">
            <nav class="sa-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('owner.dashboard') }}">Admin Food Court</a>
                <span aria-hidden="true">/</span>
                <span>@yield('breadcrumb', 'Dashboard')</span>
            </nav>
            <h1 class="sa-page-title">@yield('page-title', 'Dashboard')</h1>
        </div>
    </div>

    <div class="sa-topbar-actions">
        <span class="fc-topbar-court" title="{{ $foodcourt->name ?? 'Food Court' }}">
            <span class="fc-topbar-court-icon">
                <x-foodcourt.icon name="Food-Court" :size="19" />
            </span>
            <span class="fc-topbar-court-copy">
                <small>Food Court</small>
                <strong>{{ $foodcourt->name ?? 'Food Court' }}</strong>
            </span>
        </span>

        <div class="sa-profile-badge">
            <span class="sa-profile-icon">
                <x-foodcourt.icon name="Administrator" :size="20" />
            </span>
            <span class="sa-profile-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <small>Food Court Admin</small>
            </span>
        </div>
    </div>
</header>
