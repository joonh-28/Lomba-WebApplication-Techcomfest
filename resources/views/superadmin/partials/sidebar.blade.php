@php
    $isDashboard = request()->routeIs('superadmin.dashboard');
    $isBanners = request()->routeIs('superadmin.banners.*');
    $isFoodcourts = request()->routeIs('superadmin.foodcourts.*');
    $homeActive = $isDashboard || $isBanners;
@endphp

<aside class="sa-sidebar" id="saSidebar" aria-label="Superadmin navigation">
    <a href="{{ route('superadmin.dashboard') }}" class="sa-brand" aria-label="FlavorLand Superadmin">
        <span class="sa-brand-text">
            <x-flavorland-logo />
            <small>Superadmin Panel</small>
        </span>
    </a>

    <nav class="sa-nav">
        <div class="sa-nav-group">
            <span class="sa-nav-label">Home</span>

            <a href="{{ route('superadmin.dashboard') }}" class="sa-nav-section {{ $homeActive ? 'is-section-active' : '' }}">
                <span class="sa-nav-icon">
                    <x-superadmin.icon name="Home" :size="19" />
                </span>
                <span>Home</span>
            </a>

            <div class="sa-subnav">
                <a href="{{ route('superadmin.dashboard') }}" class="sa-subnav-link {{ $isDashboard ? 'is-active' : '' }}">
                    <span class="sa-subnav-dot"></span>
                    System Dashboard
                </a>
                <a href="{{ route('superadmin.banners.index') }}" class="sa-subnav-link {{ $isBanners ? 'is-active' : '' }}">
                    <span class="sa-subnav-dot"></span>
                    Landing Page Banner Manage
                </a>
            </div>
        </div>

        <div class="sa-nav-group">
            <span class="sa-nav-label">Management</span>

            <a href="{{ route('superadmin.foodcourts.index') }}" class="sa-nav-link {{ $isFoodcourts ? 'is-active' : '' }}">
                <span class="sa-nav-icon">
                    <x-superadmin.icon name="Food-Court" :size="19" />
                </span>
                <span>Foodcourts Manage</span>
            </a>
        </div>
    </nav>

    <div class="sa-sidebar-footer">
        <div class="sa-sidebar-profile">
            <span class="sa-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="sa-sidebar-profile-text">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->email }}</small>
            </span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sa-logout">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M9 14l-4 -4l4 -4" />
                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                </svg>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
