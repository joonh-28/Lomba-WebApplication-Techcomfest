@php
    $isDashboard = request()->routeIs('owner.dashboard');
    $isOverview = request()->routeIs('owner.overview');
    $isStallManagement = request()->routeIs('owner.merchants.*');
    $isFoodcourtInfo = request()->routeIs('owner.foodcourt.*');
    $isPassword = request()->routeIs('owner.account.password*');
    $homeActive = $isDashboard || $isOverview;
    $settingsActive = $isFoodcourtInfo || $isPassword;
    $foodcourt = auth()->user()->foodcourt;
@endphp

<aside class="sa-sidebar" id="saSidebar" aria-label="Food court admin navigation">
    <a href="{{ route('owner.dashboard') }}" class="sa-brand" aria-label="FlavorLand admin">
        <span class="sa-brand-text">
            <x-flavorland-logo />
            <small>Admin Food Court</small>
        </span>
    </a>

    <nav class="sa-nav">
        <div class="sa-nav-group">
            <a href="{{ route('owner.dashboard') }}" class="fc-nav-section {{ $homeActive ? 'is-section-active' : '' }}">
                <span class="sa-nav-icon">
                    <x-foodcourt.icon name="Home" :size="19" />
                </span>
                <span>Home</span>
            </a>

            <div class="sa-subnav">
                <a href="{{ route('owner.dashboard') }}" class="fc-subnav-link {{ $isDashboard ? 'is-active' : '' }}">
                    <span class="fc-subnav-dot"></span>
                    Dashboard
                </a>
                <a href="{{ route('owner.overview') }}" class="fc-subnav-link {{ $isOverview ? 'is-active' : '' }}">
                    <span class="fc-subnav-dot"></span>
                    Food court overview
                </a>
            </div>
        </div>

        <div class="sa-nav-group">
            <a href="{{ route('owner.merchants.index') }}" class="fc-nav-section {{ $isStallManagement ? 'is-section-active' : '' }}">
                <span class="sa-nav-icon">
                    <x-foodcourt.icon name="Restaurant" :size="19" />
                </span>
                <span>Food stall</span>
            </a>

            <div class="sa-subnav">
                <a href="{{ route('owner.merchants.index') }}" class="fc-subnav-link {{ $isStallManagement ? 'is-active' : '' }}">
                    <span class="fc-subnav-dot"></span>
                    Food stall management
                </a>
            </div>
        </div>

        <div class="sa-nav-group">
            <a href="{{ route('owner.foodcourt.edit') }}" class="fc-nav-section {{ $settingsActive ? 'is-section-active' : '' }}">
                <span class="sa-nav-icon">
                    <x-foodcourt.icon name="Administrator" :size="19" />
                </span>
                <span>Settings</span>
            </a>

            <div class="sa-subnav">
                <a href="{{ route('owner.foodcourt.edit') }}" class="fc-subnav-link {{ $isFoodcourtInfo ? 'is-active' : '' }}">
                    <span class="fc-subnav-dot"></span>
                    Food court information
                </a>
                <a href="{{ route('owner.account.password.edit') }}" class="fc-subnav-link {{ $isPassword ? 'is-active' : '' }}">
                    <span class="fc-subnav-dot"></span>
                    Password
                </a>
            </div>
        </div>
    </nav>

    <div class="sa-sidebar-footer">
        <div class="sa-sidebar-profile">
            <span class="sa-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="sa-sidebar-profile-text">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ $foodcourt->name ?? 'Food court admin' }}</small>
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
