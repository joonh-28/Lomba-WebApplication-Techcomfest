<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Foodstall')</title>
    <style>
        :root {
            --sa-bg: #EAEBED;
            --sa-surface: #FFFFFF;
            --sa-border: #D6D8DC;
            --sa-primary: #006989;
            --sa-accent: #01A7C2;
            --sa-text: #1E293B;
            --sa-body: #475569;
            --sa-muted: #64748B;
            --sa-border-soft: #E8ECF1;
            --sa-surface-soft: #F8FAFC;
            --sa-danger: #DC2626;
            --sa-success: #059669;
            --sa-warning: #F59E0B;
            --sa-info: #3B82F6;
            --sa-radius-sm: 8px;
            --sa-radius-md: 12px;
            --sa-radius-lg: 16px;
            --sa-radius-full: 9999px;
            --sa-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --sa-shadow-md: 0 8px 24px rgba(15, 23, 42, 0.06);
            --sa-shadow-lg: 0 16px 32px rgba(15, 23, 42, 0.08);
            --sa-sidebar-width: 268px;
            --sa-topbar-height: 76px;
            --sa-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            /* Aliases kept for shared partials that still use the legacy token names. */
            --text-secondary: #475569;
            --radius-md: 12px;
            --color-bg-tertiary: #F1F5F9;
            --color-primary-medium: #006989;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        [hidden] {
            display: none !important;
        }

        html {
            font-size: 16px;
        }

        body {
            font-family: var(--sa-font);
            font-size: 14px;
            line-height: 1.55;
            color: var(--sa-text);
            background-color: var(--sa-bg);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            border: none;
            background: none;
            cursor: pointer;
        }

        img {
            max-width: 100%;
        }

        .sa-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: inherit;
            line-height: 0;
        }

        .sa-icon svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* Layout */
        .sa-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sa-sidebar-width);
            background: var(--sa-surface);
            border-right: 1px solid var(--sa-border);
            box-shadow: var(--sa-shadow-sm);
            display: flex;
            flex-direction: column;
            z-index: 300;
            transition: transform 220ms ease;
        }

        .sa-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: var(--sa-topbar-height);
            padding: 12px 18px 12px 22px;
            border-bottom: 1px solid var(--sa-border-soft);
            flex-shrink: 0;
        }

        .sa-brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .sa-brand-status {
            flex-shrink: 0;
        }

        .sa-brand-toggle {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 8px;
            border-radius: var(--sa-radius-full);
            border: 1px solid var(--sa-border);
            background: var(--sa-surface);
            color: var(--sa-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.02em;
            transition: border-color 160ms ease, color 160ms ease, background 160ms ease;
        }

        .sa-brand-toggle:hover {
            border-color: var(--sa-accent);
            color: var(--sa-primary);
            background: #F0FAFC;
        }

        .sa-brand-toggle-track {
            position: relative;
            width: 28px;
            height: 16px;
            border-radius: var(--sa-radius-full);
            background: #CBD5E1;
            transition: background 160ms ease;
        }

        .sa-brand-toggle-track::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #FFFFFF;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.2);
            transition: transform 160ms ease;
        }

        .sa-brand-toggle.is-on {
            border-color: rgba(1, 167, 194, 0.4);
            color: var(--sa-primary);
            background: #F0FAFC;
        }

        .sa-brand-toggle.is-on .sa-brand-toggle-track {
            background: var(--sa-accent);
        }

        .sa-brand-toggle.is-on .sa-brand-toggle-track::after {
            transform: translateX(12px);
        }

        .sa-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--sa-primary);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sa-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            min-width: 0;
        }

        .sa-brand-text strong {
            font-size: 17px;
            font-weight: 700;
            color: var(--sa-primary);
            letter-spacing: -0.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sa-brand-text small {
            font-size: 11px;
            font-weight: 500;
            color: var(--sa-muted);
            margin-top: 3px;
        }

        .sa-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 14px;
        }

        .sa-nav-group {
            margin-bottom: 24px;
        }

        .sa-nav-label {
            display: block;
            padding: 0 12px;
            margin-bottom: 8px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--sa-muted);
        }

        .sa-nav-link,
        .sa-nav-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border-radius: var(--sa-radius-sm);
            font-size: 13px;
            font-weight: 600;
            color: var(--sa-text);
            transition: background 160ms ease, color 160ms ease;
        }

        .sa-nav-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--sa-body);
            background: var(--sa-surface-soft);
            transition: background 160ms ease, color 160ms ease;
        }

        .sa-nav-link:hover {
            background: #EEF8FA;
            color: var(--sa-primary);
        }

        .sa-nav-link:hover .sa-nav-icon {
            background: rgba(1, 167, 194, 0.12);
            color: var(--sa-primary);
        }

        .sa-nav-link.is-active {
            background: var(--sa-primary);
            color: #FFFFFF;
            box-shadow: var(--sa-shadow-sm);
        }

        .sa-nav-link.is-active .sa-nav-icon {
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
        }

        .sa-nav-section.is-section-active {
            background: rgba(1, 167, 194, 0.1);
            color: var(--sa-primary);
        }

        .sa-nav-section.is-section-active .sa-nav-icon {
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        .sa-subnav {
            margin: 6px 0 0 25px;
            padding-left: 14px;
            border-left: 1px solid var(--sa-border);
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .sa-subnav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--sa-radius-sm);
            font-size: 12px;
            font-weight: 500;
            color: var(--sa-muted);
            transition: background 160ms ease, color 160ms ease;
        }

        .sa-subnav-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--sa-border);
            flex-shrink: 0;
            transition: background 160ms ease;
        }

        .sa-subnav-link:hover {
            background: var(--sa-surface-soft);
            color: var(--sa-primary);
        }

        .sa-subnav-link.is-active {
            background: rgba(1, 167, 194, 0.12);
            color: var(--sa-primary);
            font-weight: 600;
        }

        .sa-subnav-link.is-active .sa-subnav-dot {
            background: var(--sa-accent);
        }

        .sa-sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--sa-border-soft);
            flex-shrink: 0;
        }

        .sa-sidebar-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: var(--sa-surface-soft);
            border: 1px solid var(--sa-border-soft);
            border-radius: 10px;
        }

        .sa-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--sa-primary);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sa-sidebar-profile-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.3;
        }

        .sa-sidebar-profile-text strong {
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sa-sidebar-profile-text small {
            font-size: 10px;
            color: var(--sa-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sa-logout {
            width: 100%;
            margin-top: 10px;
            height: 38px;
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-sm);
            background: var(--sa-surface);
            color: var(--sa-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            transition: all 160ms ease;
        }

        .sa-logout:hover {
            border-color: var(--sa-primary);
            color: var(--sa-primary);
            background: var(--sa-surface-soft);
        }

        .sa-sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 250;
            opacity: 0;
            visibility: hidden;
            transition: opacity 200ms ease, visibility 200ms ease;
        }

        .sa-main {
            margin-left: var(--sa-sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sa-topbar {
            position: sticky;
            top: 0;
            z-index: 200;
            height: var(--sa-topbar-height);
            padding: 0 28px;
            background: var(--sa-surface);
            border-bottom: 1px solid var(--sa-border);
            box-shadow: var(--sa-shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .sa-topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .sa-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-sm);
            background: var(--sa-surface);
            color: var(--sa-text);
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sa-heading {
            min-width: 0;
        }

        .sa-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: var(--sa-muted);
            margin-bottom: 3px;
        }

        .sa-breadcrumb a:hover {
            color: var(--sa-primary);
        }

        .sa-breadcrumb span:last-child {
            color: var(--sa-primary);
            font-weight: 600;
        }

        .sa-page-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--sa-text);
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sa-topbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .sa-search {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 280px;
            height: 42px;
            padding: 0 13px;
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-sm);
            background: var(--sa-surface-soft);
            color: var(--sa-muted);
            transition: border-color 160ms ease, box-shadow 160ms ease, background 160ms ease;
        }

        .sa-search:focus-within {
            background: var(--sa-surface);
            border-color: var(--sa-accent);
            box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.16);
        }

        .sa-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 13px;
            color: var(--sa-text);
        }

        .sa-search input::placeholder {
            color: var(--sa-muted);
        }

        .sa-profile-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 12px 5px 5px;
            border: 1px solid var(--sa-border);
            border-radius: 10px;
            background: var(--sa-surface);
        }

        .sa-profile-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(0, 105, 137, 0.1);
            color: var(--sa-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sa-profile-copy {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .sa-profile-copy strong {
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-text);
        }

        .sa-profile-copy small {
            font-size: 10px;
            color: var(--sa-muted);
        }

        .sa-content {
            width: 100%;
            max-width: 1560px;
            margin: 0 auto;
            padding: 24px;
            flex: 1;
        }

        /* Page header */
        .sa-page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .sa-page-head h2 {
            font-size: 17px;
            font-weight: 700;
            color: var(--sa-text);
            line-height: 1.3;
        }

        .sa-page-head p {
            margin-top: 4px;
            font-size: 13px;
            color: var(--sa-muted);
            max-width: 640px;
        }

        .sa-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Alerts */
        .sa-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 10px;
            border: 1px solid;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .sa-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .sa-alert-success {
            background: #ECFDF5;
            border-color: #A7F3D0;
            color: #065F46;
        }

        .sa-alert-error {
            background: #FEF2F2;
            border-color: #FECACA;
            color: #991B1B;
        }

        /* Cards */
        .sa-card {
            background: var(--sa-surface);
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-md);
            box-shadow: var(--sa-shadow-sm);
            overflow: hidden;
        }

        .sa-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 24px;
            border-bottom: 1px solid var(--sa-border-soft);
        }

        .sa-card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .sa-card-subtitle {
            margin-top: 2px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .sa-card-body {
            padding: 24px;
        }

        .sa-card-body.is-flush {
            padding: 0;
        }

        /* Buttons */
        .sa-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: var(--sa-radius-sm);
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background 160ms ease, border-color 160ms ease, color 160ms ease, transform 160ms ease;
        }

        .sa-btn:active {
            transform: translateY(1px);
        }

        .sa-btn-primary {
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        .sa-btn-primary:hover {
            background: var(--sa-accent);
            color: #FFFFFF;
        }

        .sa-btn-accent {
            background: var(--sa-accent);
            color: #FFFFFF;
        }

        .sa-btn-accent:hover {
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        .sa-btn-accent .sa-icon {
            color: #FFFFFF;
        }

        .sa-btn-secondary {
            background: var(--sa-surface);
            color: var(--sa-primary);
            border-color: var(--sa-border);
        }

        .sa-btn-secondary:hover {
            background: #F0FAFC;
            border-color: var(--sa-accent);
            color: var(--sa-primary);
        }

        .sa-btn-danger {
            background: var(--sa-surface);
            color: var(--sa-danger);
            border-color: #FECACA;
        }

        .sa-btn-danger:hover {
            background: #FEF2F2;
            border-color: var(--sa-danger);
        }

        .sa-btn-sm {
            height: 34px;
            padding: 0 12px;
            font-size: 12px;
        }

        .sa-btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            flex-shrink: 0;
        }

        .sa-btn-icon.sa-btn-sm {
            width: 34px;
            height: 34px;
        }

        .sa-btn-primary .sa-icon {
            color: #FFFFFF;
        }

        /* Forms */
        .sa-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .sa-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 18px;
        }

        .sa-form-grid .sa-field {
            margin-bottom: 0;
        }

        .sa-field > label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--sa-text);
        }

        .sa-field > label.sa-switch-wrap {
            display: inline-flex;
            align-self: flex-start;
            font-weight: 500;
        }

        .sa-input,
        .sa-select,
        .sa-textarea {
            width: 100%;
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-sm);
            background: var(--sa-surface);
            color: var(--sa-text);
            padding: 10px 12px;
            font-size: 14px;
            line-height: 1.4;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        .sa-input:focus,
        .sa-select:focus,
        .sa-textarea:focus {
            outline: none;
            border-color: var(--sa-accent);
            box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.16);
        }

        .sa-input::placeholder,
        .sa-textarea::placeholder {
            color: #94A3B8;
        }

        .sa-textarea {
            min-height: 112px;
            resize: vertical;
        }

        .sa-hint {
            font-size: 12px;
            color: var(--sa-muted);
        }

        .sa-file-input {
            width: 100%;
            border: 1px dashed var(--sa-border);
            border-radius: var(--sa-radius-sm);
            padding: 10px 12px;
            font-size: 13px;
            background: var(--sa-surface-soft);
            color: var(--sa-text);
        }

        .sa-file-input:focus {
            outline: none;
            border-color: var(--sa-accent);
            box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.16);
        }

        .sa-checkbox-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 500;
            color: var(--sa-text);
            cursor: pointer;
        }

        .sa-checkbox-row input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--sa-primary);
            cursor: pointer;
        }

        .sa-form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 8px;
            padding-top: 20px;
            border-top: 1px solid var(--sa-border-soft);
        }

        /* KPI cards */
        .sa-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .sa-kpi-grid.is-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .sa-stat-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 20px;
            background: var(--sa-surface);
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-md);
            box-shadow: var(--sa-shadow-sm);
            min-width: 0;
        }

        .sa-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sa-stat-icon-primary {
            background: rgba(0, 105, 137, 0.12);
            color: var(--sa-primary);
        }

        .sa-stat-icon-accent {
            background: rgba(1, 167, 194, 0.13);
            color: var(--sa-accent);
        }

        .sa-stat-icon-neutral {
            background: #F1F5F9;
            color: var(--sa-muted);
        }

        .sa-stat-content {
            min-width: 0;
        }

        .sa-stat-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--sa-muted);
        }

        .sa-stat-value {
            display: block;
            margin: 3px 0;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.01em;
            color: var(--sa-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sa-stat-meta {
            display: block;
            font-size: 11px;
            color: var(--sa-muted);
        }

        /* Tables */
        .sa-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .sa-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .sa-table th {
            padding: 12px 20px;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--sa-muted);
            background: var(--sa-surface-soft);
            border-bottom: 1px solid var(--sa-border);
            white-space: nowrap;
        }

        .sa-table td {
            padding: 15px 20px;
            vertical-align: middle;
            color: var(--sa-text);
            border-bottom: 1px solid var(--sa-border-soft);
        }

        .sa-table tbody tr:last-child td {
            border-bottom: none;
        }

        .sa-table tbody tr {
            transition: background 140ms ease;
        }

        .sa-table tbody tr:hover {
            background: #F8FBFC;
        }

        .sa-cell-sub {
            display: block;
            margin-top: 2px;
            font-size: 11px;
            color: var(--sa-muted);
        }

        .sa-meta-inline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--sa-text);
            white-space: nowrap;
        }

        .sa-meta-inline .sa-icon {
            color: var(--sa-muted);
        }

        .sa-row-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Filter bar */
        .sa-filter-bar {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 20px;
        }

        .sa-filter-field {
            flex: 1;
            min-width: 190px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sa-filter-field label {
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-muted);
        }

        .sa-filter-field .sa-input,
        .sa-filter-field .sa-select {
            height: 40px;
            padding: 0 12px;
        }

        /* Filter pills */
        .sa-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .sa-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 15px;
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-full);
            background: var(--sa-surface);
            color: var(--sa-muted);
            font-size: 12px;
            font-weight: 600;
            transition: background 160ms ease, border-color 160ms ease, color 160ms ease;
        }

        .sa-pill:hover {
            border-color: var(--sa-accent);
            color: var(--sa-primary);
            background: #F0FAFC;
        }

        .sa-pill.is-active {
            border-color: var(--sa-primary);
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        /* Menu control bar */
        .sa-control-bar {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 20px;
        }

        .sa-control-bar .sa-field {
            margin-bottom: 0;
        }

        .sa-control-grow {
            flex: 1;
            min-width: 220px;
        }

        .sa-control-select {
            min-width: 180px;
        }

        .sa-control-actions {
            margin-left: auto;
        }

        /* Badges */
        .sa-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            line-height: 1.3;
        }

        .sa-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .sa-badge.is-active {
            background: rgba(1, 167, 194, 0.13);
            color: var(--sa-primary);
        }

        .sa-badge.is-plain {
            background: var(--sa-surface-soft);
            color: var(--sa-muted);
            border: 1px solid var(--sa-border-soft);
        }

        .sa-badge.is-plain::before {
            display: none;
        }

        .sa-badge-order-new {
            background: #E0F2FE;
            color: #006989;
            border: none;
        }

        .sa-badge-order-new::before {
            background: #006989;
        }

        .sa-badge-order-preparing {
            background: #FEF3C7;
            color: #92400E;
            border: none;
        }

        .sa-badge-order-preparing::before {
            background: #92400E;
        }

        .sa-badge-order-completed {
            background: #DCFCE7;
            color: #166534;
            border: none;
        }

        .sa-badge-order-completed::before {
            background: #166534;
        }

        .sa-badge-order-cancelled {
            background: #FEE2E2;
            color: #991B1B;
            border: none;
        }

        .sa-badge-order-cancelled::before {
            background: #991B1B;
        }

        .sa-input-icon {
            color: var(--sa-muted);
        }

        .sa-photo-icon {
            color: var(--sa-muted);
        }

        /* Menu Grid */
        .fc-menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        .fc-menu-card {
            background: var(--sa-surface);
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-lg);
            overflow: hidden;
            transition: all 180ms ease;
        }

        .fc-menu-card:hover {
            box-shadow: var(--sa-shadow-md);
            transform: translateY(-2px);
        }

        .fc-menu-image {
            height: 160px;
            background: var(--sa-surface-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sa-muted);
            position: relative;
            overflow: hidden;
        }

        .fc-menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .fc-menu-content {
            padding: 20px;
        }

        .fc-menu-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }

        .fc-menu-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--sa-text);
        }

        .fc-menu-category {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: var(--sa-radius-full);
            text-transform: capitalize;
        }

        .category-makanan { background: rgba(0, 105, 137, 0.1); color: var(--sa-primary); }
        .category-minuman { background: rgba(5, 150, 105, 0.1); color: var(--sa-success); }
        .category-snack { background: rgba(245, 158, 11, 0.1); color: var(--sa-warning); }
        .category-dessert { background: rgba(236, 72, 153, 0.1); color: #EC4899; }

        .fc-menu-desc {
            font-size: 13px;
            color: var(--sa-body);
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .fc-menu-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--sa-border-soft);
        }

        .fc-menu-price {
            font-size: 17px;
            font-weight: 700;
            color: var(--sa-primary);
        }

        .fc-menu-actions {
            display: flex;
            gap: 8px;
        }

        .fc-menu-action-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sa-primary);
            border-radius: var(--sa-radius-sm);
            transition: all 140ms ease;
        }

        .fc-menu-action-btn:hover {
            background: var(--sa-bg);
            color: var(--sa-primary);
        }

        /* Toggle Switch */
        .sa-switch {
            position: relative;
            width: 42px;
            height: 24px;
            padding: 0;
            border-radius: 999px;
            background: #CBD5E1;
            transition: background 180ms ease;
            flex-shrink: 0;
        }

        .sa-switch::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #FFFFFF;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.2);
            transition: transform 180ms ease;
        }

        .sa-switch.is-on {
            background: var(--sa-accent);
        }

        .sa-switch.is-on::after {
            transform: translateX(18px);
        }

        .sa-switch-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .sa-switch-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .sa-switch-input:checked + .sa-switch {
            background: var(--sa-accent);
        }

        .sa-switch-input:checked + .sa-switch::after {
            transform: translateX(18px);
        }

        .sa-switch-input:focus-visible + .sa-switch {
            box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.24);
        }

        .sa-switch-text-on,
        .sa-switch-text-off {
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-muted);
            white-space: nowrap;
        }

        .sa-switch-text-off {
            color: var(--sa-body);
        }

        .sa-switch-text-on {
            display: none;
            color: var(--sa-primary);
        }

        .sa-switch-input:checked ~ .sa-switch-text-on {
            display: inline;
        }

        .sa-switch-input:checked ~ .sa-switch-text-off {
            display: none;
        }

        /* Incoming order queue */
        .sa-order-queue {
            display: grid;
            gap: 14px;
            padding: 20px;
        }

        .sa-order-card {
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-md);
            background: var(--sa-surface);
            padding: 16px;
        }

        .sa-order-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .sa-order-card-id {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .sa-order-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 6px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .sa-order-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .sa-order-items {
            list-style: none;
            display: grid;
            gap: 8px;
            margin: 14px 0;
            padding: 12px 0;
            border-top: 1px dashed var(--sa-border);
            border-bottom: 1px dashed var(--sa-border);
        }

        .sa-order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
            color: var(--sa-body);
        }

        .sa-order-item strong {
            color: var(--sa-text);
            font-weight: 600;
        }

        .sa-order-item-qty {
            color: var(--sa-muted);
            font-size: 12px;
        }

        .sa-order-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .sa-order-total {
            display: flex;
            align-items: baseline;
            gap: 8px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .sa-order-total strong {
            font-size: 17px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .sa-order-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Modal */
        .sa-modal {
            position: fixed;
            inset: 0;
            z-index: 500;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.55);
        }

        .sa-modal.is-open {
            display: flex;
        }

        .sa-modal-dialog {
            width: 100%;
            max-width: 640px;
            max-height: calc(100vh - 40px);
            overflow: auto;
            background: var(--sa-surface);
            border-radius: var(--sa-radius-lg);
            box-shadow: var(--sa-shadow-lg);
        }

        .sa-modal-head {
            position: sticky;
            top: 0;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 22px;
            background: var(--sa-surface);
            border-bottom: 1px solid var(--sa-border-soft);
        }

        .sa-modal-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .sa-modal-close {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-sm);
            background: var(--sa-surface);
            color: var(--sa-text);
            transition: border-color 160ms ease, color 160ms ease, background 160ms ease;
        }

        .sa-modal-close:hover {
            border-color: var(--sa-accent);
            color: var(--sa-primary);
            background: #F0FAFC;
        }

        .sa-modal-body {
            padding: 22px;
        }

        .sa-modal-foot {
            position: sticky;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 22px;
            background: var(--sa-surface);
            border-top: 1px solid var(--sa-border-soft);
        }

        .sa-modal-foot .sa-btn {
            min-width: 124px;
        }

        /* Photo input */
        .sa-photo-field {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .sa-photo-preview {
            width: 96px;
            height: 96px;
            border-radius: var(--sa-radius-md);
            border: 1px dashed var(--sa-border);
            background: var(--sa-surface-soft);
            color: var(--sa-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .sa-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sa-photo-field-body {
            flex: 1;
            min-width: 0;
        }

        /* Profile */
        .sa-avatar-lg {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: rgba(0, 105, 137, 0.1);
            color: var(--sa-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
        }

        .sa-section-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--sa-text);
            margin-bottom: 14px;
        }

        /* Empty states */
        .sa-empty {
            padding: 46px 24px;
            text-align: center;
            color: var(--sa-muted);
        }

        .sa-empty-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 12px;
            border-radius: 12px;
            background: #F1F5F9;
            color: var(--sa-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sa-empty strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 600;
            color: var(--sa-text);
        }

        .sa-empty p {
            font-size: 13px;
            color: var(--sa-muted);
        }

        /* Pagination */
        .sa-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 24px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sa-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 960px) {
            .sa-sidebar {
                transform: translateX(-100%);
            }

            body.sa-nav-open .sa-sidebar {
                transform: translateX(0);
            }

            body.sa-nav-open .sa-sidebar-overlay {
                opacity: 1;
                visibility: visible;
            }

            .sa-main {
                margin-left: 0;
            }

            .sa-menu-btn {
                display: inline-flex;
            }

            .sa-topbar {
                padding: 0 18px;
            }

            .sa-content {
                padding: 20px;
            }

            .sa-search {
                width: 200px;
            }
        }

        @media (max-width: 720px) {
            .sa-topbar {
                gap: 12px;
            }

            .sa-search {
                display: none;
            }

            .sa-profile-copy {
                display: none;
            }

            .sa-profile-badge {
                padding: 4px;
            }

            .sa-page-title {
                font-size: 17px;
            }

            .sa-breadcrumb {
                font-size: 10px;
            }

            .sa-content {
                padding: 16px;
            }

            .sa-kpi-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .sa-form-grid {
                grid-template-columns: 1fr;
            }

            .sa-card-header,
            .sa-card-body {
                padding-left: 18px;
                padding-right: 18px;
            }

            .sa-table th,
            .sa-table td {
                padding-left: 16px;
                padding-right: 16px;
            }

            .sa-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .sa-form-actions .sa-btn {
                width: 100%;
            }

            .fc-menu-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .sa-control-bar {
                align-items: stretch;
            }

            .sa-control-grow,
            .sa-control-select {
                min-width: 100%;
            }

            .sa-control-actions {
                margin-left: 0;
                width: 100%;
            }

            .sa-control-actions .sa-btn {
                width: 100%;
            }

            .sa-order-item {
                flex-wrap: wrap;
            }

            .sa-order-foot {
                flex-direction: column;
                align-items: stretch;
            }

            .sa-order-actions .sa-btn {
                flex: 1;
            }

            .sa-modal {
                padding: 12px;
            }

            .sa-modal-dialog {
                max-height: calc(100vh - 24px);
            }

            .sa-modal-head,
            .sa-modal-body,
            .sa-modal-foot {
                padding-left: 16px;
                padding-right: 16px;
            }

            .sa-modal-foot .sa-btn {
                flex: 1;
                min-width: 0;
            }

            .sa-photo-field {
                flex-direction: column;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $sidebarMerchant = $merchant ?? auth()->user()->merchant;
        $sidebarIsOpen = (bool) ($sidebarMerchant->is_active ?? false);
    @endphp
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sa-sidebar" id="sidebar" role="navigation" aria-label="Navigasi admin">
            <div class="sa-brand">
                <a href="{{ route('merchant.dashboard') }}" class="sa-brand-link" aria-label="Admin Foodstall">
                    <span class="sa-brand-icon">
                        <x-icon name="Restaurant" :size="28" />
                    </span>
                    <span class="sa-brand-text">
                        <strong>{{ $sidebarMerchant->name ?? 'Admin Foodstall' }}</strong>
                        <small>Admin Foodstall</small>
                    </span>
                </a>
                <form action="{{ route('merchant.status') }}" method="POST" class="sa-brand-status">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="{{ $sidebarIsOpen ? 0 : 1 }}">
                    <button type="submit" class="sa-brand-toggle {{ $sidebarIsOpen ? 'is-on' : '' }}" aria-pressed="{{ $sidebarIsOpen ? 'true' : 'false' }}" title="{{ $sidebarIsOpen ? 'Close foodstall' : 'Open foodstall' }}">
                        <span class="sa-brand-toggle-track" aria-hidden="true"></span>
                        <span>{{ $sidebarIsOpen ? 'Open' : 'Closed' }}</span>
                    </button>
                </form>
            </div>
            
            <nav class="sa-nav" aria-label="Menu utama">
                <div class="sa-nav-group">
                    <span class="sa-nav-label">Main</span>
                    <div class="sa-nav-list">
                        <a href="{{ route('merchant.dashboard') }}" class="sa-nav-link {{ request()->routeIs('merchant.dashboard') ? 'is-active' : '' }}">
                            <span class="sa-nav-icon">
                                <x-icon name="Home" :size="18" />
                            </span>
                            <span>Home</span>
                        </a>
                        
                        <div class="sa-subnav">
                            <a href="{{ route('merchant.dashboard') }}#todays-orders" class="sa-subnav-link {{ request()->routeIs('merchant.dashboard') ? 'is-active' : '' }}">
                                <span class="sa-subnav-dot"></span>
                                <span>Order masuk hari ini</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="sa-nav-group">
                    <span class="sa-nav-label">Operations</span>
                    <div class="sa-nav-list">
                        <a href="{{ route('merchant.orders') }}" class="sa-nav-link {{ request()->routeIs('merchant.orders') ? 'is-active' : '' }}">
                            <span class="sa-nav-icon">
                                <x-icon name="Order-List" :size="18" />
                            </span>
                            <span>Order</span>
                        </a>
                        
                        <div class="sa-subnav">
                            <a href="{{ route('merchant.orders') }}" class="sa-subnav-link {{ request()->routeIs('merchant.orders') ? 'is-active' : '' }}">
                                <span class="sa-subnav-dot"></span>
                                <span>Order management</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="sa-nav-group">
                    <span class="sa-nav-label">Catalog</span>
                    <div class="sa-nav-list">
                        <a href="{{ route('merchant.menu.index') }}" class="sa-nav-link {{ request()->routeIs('merchant.menu.*') ? 'is-active' : '' }}">
                            <span class="sa-nav-icon">
                                <x-icon name="Menu-List" :size="18" />
                            </span>
                            <span>Menu</span>
                        </a>
                        
                        <div class="sa-subnav">
                            <a href="{{ route('merchant.menu.index') }}" class="sa-subnav-link {{ request()->routeIs('merchant.menu.index') ? 'is-active' : '' }}">
                                <span class="sa-subnav-dot"></span>
                                <span>Menu management</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="sa-nav-group">
                    <span class="sa-nav-label">Account</span>
                    <div class="sa-nav-list">
                        <a href="{{ route('merchant.account') }}" class="sa-nav-section {{ request()->routeIs('merchant.account') || request()->routeIs('merchant.account.*') ? 'is-section-active' : '' }}">
                            <span class="sa-nav-icon">
                                <x-icon name="User-Account" :size="18" />
                            </span>
                            <span>Account</span>
                        </a>
                        
                        <div class="sa-subnav">
                            <a href="{{ route('merchant.account') }}" class="sa-subnav-link {{ request()->routeIs('merchant.account') ? 'is-active' : '' }}">
                                <span class="sa-subnav-dot"></span>
                                <span>Profile</span>
                            </a>
                            <a href="{{ route('merchant.account.info') }}" class="sa-subnav-link {{ request()->routeIs('merchant.account.info') ? 'is-active' : '' }}">
                                <span class="sa-subnav-dot"></span>
                                <span>Foodstall information</span>
                            </a>
                            <a href="{{ route('merchant.account.password') }}" class="sa-subnav-link {{ request()->routeIs('merchant.account.password') ? 'is-active' : '' }}">
                                <span class="sa-subnav-dot"></span>
                                <span>Password</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
            
            <div class="sa-sidebar-footer">
                <div class="sa-sidebar-profile">
                    <div class="sa-avatar">{{ strtoupper(auth()->user()->name[0]) }}</div>
                    <div class="sa-sidebar-profile-text">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Admin Foodstall</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sa-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sa-sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

        <!-- Main Content -->
        <main class="sa-main" role="main">
            <!-- Top Bar -->
            <header class="sa-topbar">
                <div class="sa-topbar-left">
                    <button class="sa-menu-btn" id="sidebarToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                    </button>
                    <div class="sa-heading">
                        @if(isset($breadcrumb))
                            <nav class="sa-breadcrumb" aria-label="Breadcrumb">
                                <a href="{{ route('merchant.dashboard') }}">Home</a>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6 -6l-6 -6"/></svg>
                                <span>{{ $breadcrumb }}</span>
                            </nav>
                        @endif
                        <h1 class="sa-page-title" id="pageTitle">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>
                
                <div class="sa-topbar-right">
                    <div class="sa-profile-badge">
                        <div class="sa-profile-icon">
                            <x-icon name="User-Account" :size="18" />
                        </div>
                        <div class="sa-profile-copy">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>Admin Foodstall</small>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="sa-content">
                @if(session('success'))
                <div class="sa-alert sa-alert-success" role="status">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="sa-alert sa-alert-error" role="alert">
                    {{ session('error') }}
                </div>
                @endif

                @if(session('password_success'))
                <div class="sa-alert sa-alert-success" role="status">
                    {{ session('password_success') }}
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        (() => {
            const body = document.body;
            const menuButton = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');
            const sidebar = document.getElementById('sidebar');

            const closeNav = () => {
                body.classList.remove('sa-nav-open');
                if (menuButton) {
                    menuButton.setAttribute('aria-expanded', 'false');
                }
            };

            if (menuButton) {
                menuButton.addEventListener('click', () => {
                    const isOpen = body.classList.toggle('sa-nav-open');
                    menuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeNav);
            }

            window.addEventListener('resize', () => {
                if (window.innerWidth > 960) {
                    closeNav();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>