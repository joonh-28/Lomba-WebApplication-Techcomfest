<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - FoodCourt')</title>
    <style>
        :root {
            --color-primary: #006989;
            --color-primary-medium: #007090;
            --color-primary-light: #01A7C2;
            --color-secondary: #A3BAC3;
            --color-bg-primary: #FDFEFD;
            --color-bg-secondary: #FFFFFF;
            --color-bg-tertiary: #F5F6F7;
            --color-text-primary: #1A1A2E;
            --color-text-secondary: #4A4A5A;
            --color-text-muted: #6B7B8C;
            --color-text-on-primary: #FFFFFF;
            --color-border: #D1D9E0;
            --color-border-light: #E8ECEF;
            --color-success: #10B981;
            --color-warning: #F59E0B;
            --color-error: #EF4444;
            --color-info: #3B82F6;
            
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.03);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.04), 0 2px 4px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.05), 0 4px 6px rgba(0, 0, 0, 0.03);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.06), 0 10px 10px rgba(0, 0, 0, 0.02);
            
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-full: 9999px;
            
            --transition-fast: 150ms ease;
            --transition-base: 250ms ease;
            
            --sidebar-width: 280px;
            --header-height: 72px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            font-size: 16px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            color: var(--color-text-primary);
            background-color: var(--color-bg-primary);
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
            font-size: inherit;
            border: none;
            background: none;
            cursor: pointer;
        }

        /* Dashboard Layout */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--color-bg-secondary);
            border-right: 1px solid var(--color-border-light);
            display: flex;
            flex-direction: column;
            z-index: 200;
            transition: transform var(--transition-base);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: var(--header-height);
            padding: 0 20px;
            border-bottom: 1px solid var(--color-border-light);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 17px;
            color: var(--color-primary);
        }

        .sidebar-logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: var(--radius-sm);
            background: var(--color-primary-medium);
            flex-shrink: 0;
        }

        .sidebar-logo-icon img {
            width: 22px;
            height: 22px;
            filter: brightness(0) invert(1);
        }

        .sidebar-logo svg {
            color: var(--color-primary-light);
        }

        .sidebar-close {
            display: none;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            color: var(--color-text-muted);
            border-radius: var(--radius-md);
        }

        .sidebar-close:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .nav-item:hover {
            background: #E0F4F9;
            color: var(--color-primary-medium);
        }

        .nav-item.active {
            background: var(--color-primary-medium);
            color: var(--color-text-on-primary);
        }

        .nav-item.active svg {
            stroke: currentColor;
        }

        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: var(--radius-sm);
            background: var(--color-primary-medium);
            flex-shrink: 0;
        }

        .nav-icon img {
            width: 18px;
            height: 18px;
            filter: brightness(0) invert(1);
        }

        .nav-item.active .nav-icon {
            background: rgba(255, 255, 255, 0.25);
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--color-border-light);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 16px;
            background: var(--color-bg-tertiary);
            border-radius: var(--radius-md);
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-primary-medium);
            color: white;
            font-weight: 700;
            font-size: 13px;
            border-radius: var(--radius-full);
        }

        .profile-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .profile-role {
            font-size: 11px;
            color: var(--color-text-muted);
        }

        .sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            color: var(--color-text-secondary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 500;
            transition: all var(--transition-fast);
        }

        .sidebar-logout:hover {
            background: #FEF2F2;
            border-color: var(--color-error);
            color: var(--color-error);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 150;
            opacity: 0;
            transition: opacity var(--transition-base);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left var(--transition-base);
        }

        /* Top Bar */
        .top-bar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--header-height);
            background: var(--color-bg-secondary);
            border-bottom: 1px solid var(--color-border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .sidebar-toggle {
            display: none;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
        }

        .sidebar-toggle:hover {
            background: var(--color-bg-tertiary);
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--color-text-primary);
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-bar-search {
            position: relative;
            display: none;
        }

        .top-bar-search svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-text-muted);
            pointer-events: none;
        }

        .search-input {
            width: 280px;
            padding: 10px 14px 10px 44px;
            font-size: 13px;
            color: var(--color-text-primary);
            background: var(--color-bg-tertiary);
            border: 2px solid transparent;
            border-radius: var(--radius-full);
            transition: all var(--transition-fast);
        }

        .search-input:focus {
            background: var(--color-bg-secondary);
            border-color: var(--color-primary-light);
            box-shadow: 0 0 0 3px #E0F4F9;
            outline: none;
            width: 320px;
        }

        .user-menu {
            position: relative;
        }

        .user-avatar-btn {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-full);
            background: var(--color-primary-medium);
            color: white;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid transparent;
            transition: all var(--transition-fast);
        }

        .user-avatar-btn:hover {
            border-color: var(--color-primary-light);
            box-shadow: var(--shadow-md);
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 240px;
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            padding: 12px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all var(--transition-fast);
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-border-light);
            margin-bottom: 8px;
        }

        .dropdown-name {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .dropdown-email {
            display: block;
            font-size: 11px;
            color: var(--color-text-muted);
            margin-top: 2px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: var(--color-text-secondary);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .dropdown-item:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .dropdown-item svg {
            color: var(--color-text-muted);
        }

        .dropdown-divider {
            margin: 8px 0;
            border-color: var(--color-border-light);
        }

        .dropdown-logout {
            color: var(--color-error);
        }

        .dropdown-logout svg {
            color: var(--color-error);
        }

        .dropdown-logout:hover {
            background: #FEF2F2;
        }

        /* Page Content */
        .page-content {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-header .page-title {
            font-size: 24px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 13px;
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
            white-space: nowrap;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-primary {
            background: var(--color-primary-medium);
            color: var(--color-text-on-primary);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover:not(:disabled) {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: transparent;
            color: var(--color-primary-medium);
            border: 2px solid var(--color-primary-medium);
        }

        .btn-outline:hover:not(:disabled) {
            background: #E0F4F9;
        }

        .card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
        }

        .content-card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card form {
            padding: 24px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--color-border-light);
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-body {
            padding: 24px;
        }

        .card-title {
            font-size: 17px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
            border-radius: var(--radius-lg);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: var(--color-bg-secondary);
        }

        .table thead {
            background: var(--color-bg-tertiary);
        }

        .table th {
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
            border-bottom: 1px solid var(--color-border);
            white-space: nowrap;
        }

        .table td {
            padding: 16px 20px;
            color: var(--color-text-secondary);
            border-bottom: 1px solid var(--color-border-light);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: background var(--transition-fast);
        }

        .table tbody tr:hover {
            background: var(--color-bg-tertiary);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table thead {
            background: var(--color-bg-tertiary);
        }

        .data-table th {
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-text-muted);
            border-bottom: 1px solid var(--color-border);
            white-space: nowrap;
        }

        .data-table td {
            padding: 16px 20px;
            color: var(--color-text-secondary);
            border-bottom: 1px solid var(--color-border-light);
            vertical-align: middle;
        }

        .data-table tbody tr {
            transition: background var(--transition-fast);
        }

        .data-table tbody tr:hover {
            background: var(--color-bg-tertiary);
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-text-secondary);
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            color: var(--color-text-primary);
            background: var(--color-bg-secondary);
            border: 2px solid var(--color-border);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--color-primary-light);
            box-shadow: 0 0 0 3px #E0F4F9;
            outline: none;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* Modals */
        .modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            animation: fadeIn 0.2s ease;
        }

        .modal-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            background: var(--color-bg-secondary);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--color-border-light);
        }

        .modal-header h2 {
            font-size: 17px;
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .modal-close {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-text-muted);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .modal-close:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .modal-body {
            padding: 24px;
            overflow-y: auto;
            flex: 1;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 20px 24px;
            border-top: 1px solid var(--color-border-light);
            background: var(--color-bg-tertiary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-close {
                display: flex;
            }
            .sidebar-overlay.active {
                display: block;
                opacity: 1;
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: flex;
            }
            .top-bar-search {
                display: none;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            .page-content {
                padding: 16px;
            }
            .content-card form,
            .card-body,
            .card-header {
                padding: 16px;
            }
            .modal-container {
                max-height: 100vh;
                max-width: 100%;
                border-radius: 0;
                height: 100vh;
            }
            .modal-body {
                max-height: calc(100vh - 140px);
            }
        }

    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar" role="navigation" aria-label="Navigasi admin">
            <div class="sidebar-header">
                @php
                    $userRole = auth()->user()->role ?? 'owner';
                    $dashboardRoute = match($userRole) {
                        'superadmin' => 'superadmin.dashboard',
                        'owner' => 'owner.dashboard',
                        'merchant' => 'merchant.dashboard',
                        default => 'owner.dashboard',
                    };
                    $logoLabel = match($userRole) {
                        'superadmin' => 'Superadmin Dashboard',
                        'owner' => 'FoodCourt Admin',
                        'merchant' => 'Admin Foodstall',
                        default => 'FoodCourt Admin',
                    };
                @endphp
                <a href="{{ route($dashboardRoute) }}" class="sidebar-logo" aria-label="FlavorLand - {{ $logoLabel }}">
                    <x-flavorland-logo />
                </a>
                <button class="sidebar-close" id="sidebarClose" aria-label="Tutup sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>
            
            <nav class="sidebar-nav" aria-label="Menu utama">
                @yield('sidebar-nav')
            </nav>
            
            <div class="sidebar-footer">
                <div class="admin-profile">
                    <div class="profile-avatar">{{ strtoupper(auth()->user()->name[0]) }}</div>
                    <div class="profile-info">
                        <span class="profile-name">{{ auth()->user()->name }}</span>
                        <span class="profile-role">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

        <!-- Main Content -->
        <main class="main-content" role="main">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="top-bar-left">
                    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                    </button>
                    <h1 class="page-title" id="pageTitle">@yield('page-title', 'Dashboard')</h1>
                </div>
                
                <div class="top-bar-right">
                    <div class="top-bar-search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="search" placeholder="Cari..." aria-label="Cari" class="search-input">
                    </div>
                    
                    <div class="user-menu">
                        <button class="user-avatar-btn" id="userMenuBtn" aria-label="Menu pengguna" aria-haspopup="true" aria-expanded="false">
                            {{ strtoupper(auth()->user()->name[0]) }}
                        </button>
                        <div class="user-dropdown" id="userDropdown" role="menu" aria-hidden="true">
                            <div class="dropdown-header">
                                <span class="dropdown-name">{{ auth()->user()->name }}</span>
                                <span class="dropdown-email">{{ auth()->user()->email }}</span>
                            </div>
                            <a href="#" class="dropdown-item" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/></svg>
                                Profil
                            </a>
                            <a href="#" class="dropdown-item" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h2.5"/><path d="M17.001 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19.001 15.5v1.5"/><path d="M19.001 21v1.5"/><path d="M22.032 17.25l-1.299 .75"/><path d="M17.27 20l-1.3 .75"/><path d="M15.97 17.25l1.3 .75"/><path d="M20.733 20l1.3 .75"/></svg>
                                Pengaturan
                            </a>
                            <hr class="dropdown-divider">
                            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                                @csrf
                                <button type="submit" class="dropdown-item dropdown-logout" role="menuitem" style="width: 100%; text-align: left; background: none; border: none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="page-content" id="pageContent">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Password change result popup -->
    @if(session('password_success') || $errors->hasAny(['current_password', 'new_password', 'new_password_confirmation']))
    @php($passwordFailed = ! session('password_success'))
    <div class="modal" id="passwordResultModal" role="dialog" aria-modal="true" aria-labelledby="passwordResultTitle">
        <div class="modal-overlay" data-close-password-modal></div>
        <div class="modal-container">
            <div class="modal-header">
                <h2 id="passwordResultTitle" style="color: {{ $passwordFailed ? 'var(--color-error)' : 'var(--color-success)' }};">
                    {{ $passwordFailed ? 'Failed to change password' : 'Password changed' }}
                </h2>
                <button type="button" class="modal-close" data-close-password-modal aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                @if($passwordFailed)
                    <p style="margin-bottom: 0.75rem; color: var(--color-text-secondary);">The password was not changed:</p>
                    <ul style="margin: 0; padding-left: 1.25rem; color: var(--color-error);">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @else
                    <p style="margin: 0; color: var(--color-text-secondary);">{{ session('password_success') }}</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-close-password-modal>OK</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const modal = document.getElementById('passwordResultModal');
            const close = () => modal.remove();
            modal.querySelectorAll('[data-close-password-modal]').forEach(el => el.addEventListener('click', close));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') close();
            }, { once: true });
        })();
    </script>
    @endif

    @stack('scripts')
    <script>
        // Sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                const isOpen = sidebar.classList.toggle('open');
                sidebarToggle.setAttribute('aria-expanded', isOpen);
                if (sidebarOverlay) sidebarOverlay.classList.toggle('active', isOpen);
            });
        }
        
        if (sidebarClose && sidebar) {
            sidebarClose.addEventListener('click', () => {
                sidebar.classList.remove('open');
                sidebarToggle?.setAttribute('aria-expanded', 'false');
                sidebarOverlay?.classList.remove('active');
            });
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                sidebarToggle?.setAttribute('aria-expanded', 'false');
                sidebarOverlay.classList.remove('active');
            });
        }

        // User dropdown
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        
        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = userDropdown.classList.toggle('active');
                userMenuBtn.setAttribute('aria-expanded', isOpen);
            });
            
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('active');
                    userMenuBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Escape key to close modals/dropdowns
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.user-dropdown.active').forEach(d => d.classList.remove('active'));
                document.querySelectorAll('[aria-expanded="true"]').forEach(el => el.setAttribute('aria-expanded', 'false'));
            }
        });
    </script>
</body>
</html>