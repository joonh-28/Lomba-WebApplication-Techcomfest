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
                <a href="{{ route('superadmin.dashboard') }}">Superadmin</a>
                <span aria-hidden="true">/</span>
                <span>@yield('breadcrumb', 'System Dashboard')</span>
            </nav>
            <h1 class="sa-page-title">@yield('page-title', 'System Dashboard')</h1>
        </div>
    </div>

    <div class="sa-topbar-actions">
        <label class="sa-search" for="saSearch">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4.35 -4.35" />
            </svg>
            <input type="search" id="saSearch" placeholder="@yield('search-placeholder', 'Search...')" autocomplete="off">
        </label>

        <div class="sa-profile-badge">
            <span class="sa-profile-icon">
                <x-superadmin.icon name="Administrator" :size="20" />
            </span>
            <span class="sa-profile-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <small>Super Admin</small>
            </span>
        </div>
    </div>
</header>
