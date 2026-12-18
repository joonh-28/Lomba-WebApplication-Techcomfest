<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Food Court Admin')</title>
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
            --sa-radius-sm: 8px;
            --sa-radius-md: 12px;
            --sa-radius-lg: 16px;
            --sa-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --sa-shadow-md: 0 8px 24px rgba(15, 23, 42, 0.06);
            --sa-sidebar-width: 268px;
            --sa-topbar-height: 76px;
            --sa-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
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

        button,
        input,
        select,
        textarea {
            font-family: inherit;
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
            height: var(--sa-topbar-height);
            padding: 0 22px;
            border-bottom: 1px solid var(--sa-border-soft);
            flex-shrink: 0;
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
        }

        .sa-brand-text strong {
            font-size: 17px;
            font-weight: 700;
            color: var(--sa-primary);
            letter-spacing: -0.01em;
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
            color: var(--sa-muted);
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
            padding: 28px;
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
            gap: 20px;
            margin-bottom: 22px;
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
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sa-stat-icon-primary {
            background: rgba(0, 105, 137, 0.1);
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

        /* Dashboard grid and chart */
        .sa-dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.75fr) minmax(300px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .sa-chart-legend {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--sa-muted);
            margin-bottom: 18px;
        }

        .sa-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .sa-legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 3px;
            display: inline-block;
        }

        .sa-legend-dot-primary {
            background: var(--sa-primary);
        }

        .sa-legend-dot-accent {
            background: var(--sa-accent);
        }

        .sa-chart {
            display: flex;
            align-items: stretch;
            gap: 12px;
            height: 260px;
            padding-top: 8px;
        }

        .sa-chart-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 8px;
        }

        .sa-chart-bars {
            height: 210px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
            padding: 0 3px;
            border-bottom: 1px solid var(--sa-border);
        }

        .sa-chart-bar {
            width: 42%;
            max-width: 18px;
            min-height: 4px;
            border-radius: 5px 5px 0 0;
            transition: height 300ms ease, opacity 160ms ease;
        }

        .sa-chart-bar:hover {
            opacity: 0.82;
        }

        .sa-chart-bar-primary {
            background: var(--sa-primary);
        }

        .sa-chart-bar-accent {
            background: var(--sa-accent);
        }

        .sa-chart-label {
            font-size: 11px;
            font-weight: 500;
            color: var(--sa-muted);
            text-align: center;
            white-space: nowrap;
        }

        .sa-chart-label span {
            display: block;
            font-size: 10px;
            color: #94A3B8;
        }

        .sa-chart-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid var(--sa-border-soft);
        }

        .sa-chart-summary-item {
            padding: 12px 14px;
            border-radius: 10px;
            background: var(--sa-surface-soft);
            border: 1px solid var(--sa-border-soft);
        }

        .sa-chart-summary-item span {
            display: block;
            font-size: 11px;
            color: var(--sa-muted);
        }

        .sa-chart-summary-item strong {
            display: block;
            margin-top: 3px;
            font-size: 16px;
            font-weight: 700;
            color: var(--sa-primary);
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

        .sa-badge.is-inactive {
            background: #F1F5F9;
            color: var(--sa-muted);
        }

        .sa-badge.is-plain {
            background: var(--sa-surface-soft);
            color: var(--sa-muted);
            border: 1px solid var(--sa-border-soft);
        }

        .sa-badge.is-plain::before {
            display: none;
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

        /* Toggle switch */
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

        @media (max-width: 1200px) {
            .sa-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sa-dashboard-grid {
                grid-template-columns: 1fr;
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

            .sa-form-grid,
            .sa-chart-summary {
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

            .sa-filter-field {
                min-width: 100%;
            }

            .sa-chart {
                gap: 6px;
            }

            .sa-chart-label {
                font-size: 10px;
            }

            .sa-chart-label span {
                font-size: 9px;
            }

            .sa-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .sa-form-actions .sa-btn {
                width: 100%;
            }
        }

        /* ============================================================
           Food Court Admin additions
           ============================================================ */
        .fc-nav-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border-radius: var(--sa-radius-sm);
            font-size: 13px;
            font-weight: 700;
            color: var(--sa-text);
            transition: background 160ms ease, color 160ms ease;
        }

        .fc-nav-section .sa-nav-icon {
            color: var(--sa-muted);
        }

        .fc-nav-section:hover {
            background: #EEF8FA;
            color: var(--sa-primary);
        }

        .fc-nav-section:hover .sa-nav-icon {
            background: rgba(1, 167, 194, 0.12);
            color: var(--sa-primary);
        }

        .fc-nav-section.is-section-active {
            background: rgba(0, 105, 137, 0.08);
            color: var(--sa-primary);
        }

        .fc-nav-section.is-section-active .sa-nav-icon {
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        .fc-subnav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--sa-radius-sm);
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-muted);
            transition: background 160ms ease, color 160ms ease;
        }

        .fc-subnav-link .fc-subnav-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--sa-border);
            flex-shrink: 0;
            transition: background 160ms ease;
        }

        .fc-subnav-link:hover {
            background: rgba(1, 167, 194, 0.1);
            color: var(--sa-primary);
        }

        .fc-subnav-link.is-active {
            background: var(--sa-primary);
            color: #FFFFFF;
            box-shadow: var(--sa-shadow-sm);
        }

        .fc-subnav-link.is-active .fc-subnav-dot {
            background: #FFFFFF;
        }

        .fc-topbar-court {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            max-width: 250px;
            padding: 5px 12px 5px 5px;
            border: 1px solid var(--sa-border);
            border-radius: 10px;
            background: var(--sa-surface-soft);
        }

        .fc-topbar-court-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--sa-primary);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .fc-topbar-court-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.25;
        }

        .fc-topbar-court-copy small {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--sa-muted);
        }

        .fc-topbar-court-copy strong {
            font-size: 12px;
            font-weight: 700;
            color: var(--sa-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fc-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .fc-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }

        .fc-summary .sa-stat-card {
            padding: 18px 20px;
        }

        .fc-hero {
            display: grid;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
            background: var(--sa-surface);
            border: 1px solid var(--sa-border);
            border-radius: var(--sa-radius-md);
            box-shadow: var(--sa-shadow-sm);
            overflow: hidden;
            margin-bottom: 22px;
        }

        .fc-hero-media {
            position: relative;
            min-height: 280px;
            background: #F1F5F9;
            color: #94A3B8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fc-hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .fc-hero-media .fc-hero-fallback {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: var(--sa-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .fc-hero-status {
            position: absolute;
            top: 16px;
            left: 16px;
        }

        .fc-hero-body {
            padding: 26px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .fc-hero-title {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.015em;
            color: var(--sa-text);
        }

        .fc-hero-loc {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--sa-primary);
        }

        .fc-hero-copy {
            font-size: 13px;
            color: var(--sa-body);
            line-height: 1.6;
            max-width: 620px;
        }

        .fc-hero-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding-top: 4px;
        }

        .fc-hero-meta-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border: 1px solid var(--sa-border-soft);
            border-radius: 10px;
            background: var(--sa-surface-soft);
        }

        .fc-hero-meta-item .sa-icon {
            color: var(--sa-primary);
            margin-top: 1px;
        }

        .fc-hero-meta-item small {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--sa-muted);
        }

        .fc-hero-meta-item strong {
            display: block;
            margin-top: 2px;
            font-size: 13px;
            font-weight: 600;
            color: var(--sa-text);
            line-height: 1.4;
        }

        .fc-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            align-items: start;
        }

        .fc-capacity-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .fc-capacity-value {
            font-size: 32px;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--sa-primary);
        }

        .fc-capacity-value span {
            font-size: 14px;
            font-weight: 600;
            color: var(--sa-muted);
            letter-spacing: 0;
        }

        .fc-progress {
            height: 9px;
            border-radius: 999px;
            background: #E8EEF2;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .fc-progress-bar {
            height: 100%;
            border-radius: inherit;
            background: var(--sa-primary);
            transition: width 300ms ease;
        }

        .fc-capacity-legend {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .fc-capacity-legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .fc-legend-swatch {
            width: 9px;
            height: 9px;
            border-radius: 3px;
            display: inline-block;
        }

        .fc-legend-swatch.is-occupied {
            background: var(--sa-primary);
        }

        .fc-legend-swatch.is-available {
            background: #E2E8F0;
        }

        .fc-table-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(48px, 1fr));
            gap: 7px;
        }

        .fc-table-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            min-height: 54px;
            padding: 6px 4px;
            border: 1px solid var(--sa-border-soft);
            border-radius: 9px;
            background: var(--sa-surface-soft);
            color: var(--sa-muted);
            font-size: 10px;
            font-weight: 600;
            line-height: 1.2;
            transition: border-color 160ms ease, background 160ms ease, color 160ms ease;
        }

        .fc-table-tile strong {
            font-size: 12px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .fc-table-tile.is-occupied {
            background: rgba(0, 105, 137, 0.1);
            border-color: rgba(0, 105, 137, 0.32);
            color: var(--sa-primary);
        }

        .fc-table-tile.is-occupied strong {
            color: var(--sa-primary);
        }

        .fc-performer-list {
            display: flex;
            flex-direction: column;
        }

        .fc-performer {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--sa-border-soft);
        }

        .fc-performer:first-child {
            padding-top: 0;
        }

        .fc-performer:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .fc-performer-rank {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--sa-surface-soft);
            color: var(--sa-muted);
            font-size: 11px;
            font-weight: 700;
        }

        .fc-performer:first-child .fc-performer-rank {
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        .fc-performer-thumb {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            overflow: hidden;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--sa-border-soft);
            background: #F1F5F9;
            color: var(--sa-primary);
        }

        .fc-performer-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .fc-performer-copy {
            flex: 1;
            min-width: 0;
        }

        .fc-performer-copy strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--sa-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fc-performer-copy small {
            display: block;
            margin-top: 2px;
            font-size: 11px;
            color: var(--sa-muted);
        }

        .fc-performer-amount {
            text-align: right;
            flex-shrink: 0;
        }

        .fc-performer-amount strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--sa-primary);
        }

        .fc-performer-amount small {
            display: block;
            font-size: 10px;
            color: var(--sa-muted);
        }

        /* Filter toolbar */
        .fc-filter-card {
            margin-bottom: 22px;
            overflow: visible;
        }

        .fc-filter-form {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            padding: 20px 24px;
        }

        .fc-filter-field {
            flex: 1;
            min-width: 240px;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .fc-filter-field > label {
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-muted);
        }

        .fc-input-icon {
            position: relative;
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .fc-input-icon > .sa-icon,
        .fc-input-icon > svg {
            position: absolute;
            left: 12px;
            color: var(--sa-muted);
            pointer-events: none;
            z-index: 1;
        }

        .fc-input-icon .sa-input,
        .fc-input-icon .sa-select {
            height: 42px;
            padding-left: 38px;
        }

        .fc-filter-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .fc-filter-actions .sa-btn {
            height: 42px;
        }

        .fc-status-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .fc-filter-label {
            margin-right: 3px;
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-muted);
        }

        .fc-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 15px;
            border: 1px solid var(--sa-border);
            border-radius: 999px;
            background: var(--sa-surface);
            color: var(--sa-muted);
            font-size: 12px;
            font-weight: 600;
            transition: background 160ms ease, border-color 160ms ease, color 160ms ease;
        }

        .fc-pill:hover {
            border-color: var(--sa-accent);
            color: var(--sa-primary);
            background: #F0FAFC;
        }

        .fc-pill.is-active {
            border-color: var(--sa-primary);
            background: var(--sa-primary);
            color: #FFFFFF;
        }

        .fc-result-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--sa-muted);
            white-space: nowrap;
        }

        .fc-result-chip {
            padding: 6px 10px;
            border: 1px solid var(--sa-border-soft);
            border-radius: 999px;
            background: var(--sa-surface-soft);
            color: var(--sa-primary);
        }

        /* Tables */
        .fc-table {
            min-width: 1080px;
        }

        .fc-table th {
            color: var(--sa-primary);
            background: #F2F9FB;
        }

        .fc-table td {
            padding-top: 16px;
            padding-bottom: 16px;
            color: var(--sa-body);
        }

        .fc-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 190px;
        }

        .fc-thumb {
            width: 58px;
            height: 44px;
            border-radius: 9px;
            overflow: hidden;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--sa-border-soft);
            background: var(--sa-surface-soft);
            color: var(--sa-primary);
        }

        .fc-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .fc-info-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 3px;
        }

        .fc-name {
            display: block;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .fc-code {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--sa-muted);
        }

        .fc-meta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
            font-size: 12px;
            color: var(--sa-body);
        }

        .fc-meta .sa-icon {
            color: var(--sa-muted);
        }

        .fc-meta-sub {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 11px;
            color: var(--sa-muted);
        }

        .fc-meta-sub .sa-icon {
            color: #94A3B8;
        }

        .fc-cap-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 7px;
            background: rgba(0, 105, 137, 0.08);
            color: var(--sa-primary);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .fc-cap-badge .sa-icon {
            color: var(--sa-primary);
        }

        .fc-status-cell {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
        }

        .fc-status-toggle {
            display: inline-flex;
        }

        .fc-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.3;
            white-space: nowrap;
        }

        .fc-status-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .fc-status-pill.is-active {
            background: #DCFCE7;
            color: #166534;
        }

        .fc-status-pill.is-inactive {
            background: #FEE2E2;
            color: #991B1B;
        }

        .fc-actions {
            flex-wrap: nowrap;
        }

        .fc-actions .sa-btn {
            width: 34px;
            min-width: 34px;
            height: 34px;
            padding: 0;
        }

        /* Live order feed */
        .fc-live-list {
            display: flex;
            flex-direction: column;
        }

        .fc-live-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid var(--sa-border-soft);
        }

        .fc-live-item:first-child {
            padding-top: 0;
        }

        .fc-live-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .fc-live-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(1, 167, 194, 0.12);
            color: var(--sa-primary);
        }

        .fc-live-body {
            flex: 1;
            min-width: 0;
        }

        .fc-live-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .fc-live-top strong {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--sa-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fc-live-top small {
            display: block;
            margin-top: 1px;
            font-size: 11px;
            color: var(--sa-muted);
        }

        .fc-live-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 6px;
            font-size: 10px;
            color: var(--sa-muted);
        }

        .fc-live-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .fc-live-meta .sa-icon {
            color: var(--sa-accent);
        }

        .fc-live-amount {
            font-size: 12px;
            font-weight: 700;
            color: var(--sa-primary);
            white-space: nowrap;
        }

        .fc-order-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .fc-order-status::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .fc-order-status.is-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .fc-order-status.is-accepted {
            background: #E0F2FE;
            color: #075985;
        }

        .fc-order-status.is-processing {
            background: rgba(1, 167, 194, 0.14);
            color: var(--sa-primary);
        }

        .fc-order-status.is-completed {
            background: #DCFCE7;
            color: #166534;
        }

        .fc-order-status.is-cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }

        .fc-stall-tags {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .fc-stall-tag {
            display: inline-flex;
            align-items: center;
            padding: 2px 6px;
            border-radius: 5px;
            background: var(--sa-surface-soft);
            border: 1px solid var(--sa-border-soft);
            color: var(--sa-muted);
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Drawer */
        .fc-drawer-overlay {
            position: fixed;
            inset: 0;
            z-index: 400;
            background: rgba(15, 23, 42, 0.48);
            opacity: 0;
            visibility: hidden;
            transition: opacity 200ms ease, visibility 200ms ease;
        }

        .fc-drawer-overlay.is-open {
            opacity: 1;
            visibility: visible;
        }

        .fc-drawer {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            z-index: 410;
            width: min(620px, 100vw);
            background: var(--sa-surface);
            border-left: 1px solid var(--sa-border);
            box-shadow: -18px 0 48px rgba(15, 23, 42, 0.16);
            transform: translateX(100%);
            transition: transform 220ms ease;
            display: flex;
            flex-direction: column;
        }

        .fc-drawer.is-open {
            transform: translateX(0);
        }

        .fc-drawer-form {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 0;
        }

        .fc-drawer-head {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            flex-shrink: 0;
            padding: 20px 24px;
            border-bottom: 1px solid var(--sa-border-soft);
        }

        .fc-drawer-title {
            flex: 1;
            min-width: 0;
        }

        .fc-drawer-title h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--sa-text);
            line-height: 1.3;
        }

        .fc-drawer-title p {
            margin-top: 3px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .fc-drawer-close {
            width: 34px;
            height: 34px;
            border-radius: var(--sa-radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--sa-muted);
            font-size: 24px;
            line-height: 1;
            transition: background 160ms ease, color 160ms ease;
        }

        .fc-drawer-close:hover {
            background: var(--sa-surface-soft);
            color: var(--sa-primary);
        }

        .fc-drawer-body {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 24px;
        }

        .fc-drawer-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
            padding: 18px 24px;
            border-top: 1px solid var(--sa-border-soft);
            background: var(--sa-surface);
        }

        .fc-btn-cancel {
            background: var(--sa-bg);
            color: var(--sa-text);
            border-color: transparent;
        }

        .fc-btn-cancel:hover {
            background: #DDE0E4;
            color: var(--sa-text);
        }

        .fc-form-section + .fc-form-section {
            margin-top: 26px;
            padding-top: 26px;
            border-top: 1px solid var(--sa-border-soft);
        }

        .fc-section-title {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 18px;
        }

        .fc-section-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 105, 137, 0.09);
            color: var(--sa-primary);
        }

        .fc-section-title h3 {
            font-size: 14px;
            font-weight: 700;
            color: var(--sa-text);
            line-height: 1.35;
        }

        .fc-section-title p {
            margin-top: 2px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .fc-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .fc-form-grid.fc-grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .fc-form-grid .sa-field {
            margin-bottom: 0;
        }

        .fc-textarea-sm {
            min-height: 86px;
        }

        .fc-upload {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border: 1px dashed var(--sa-border);
            border-radius: 10px;
            background: var(--sa-surface-soft);
            cursor: pointer;
            transition: border-color 160ms ease, background 160ms ease, box-shadow 160ms ease;
        }

        .fc-upload:hover {
            border-color: var(--sa-accent);
            background: #F5FCFD;
        }

        .fc-upload:focus-within {
            border-color: var(--sa-accent);
            box-shadow: 0 0 0 3px rgba(1, 167, 194, 0.16);
        }

        .fc-upload-preview {
            width: 92px;
            height: 64px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--sa-border-soft);
            background: var(--sa-surface);
            color: var(--sa-primary);
        }

        .fc-upload-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .fc-upload-copy {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .fc-upload-copy strong {
            font-size: 13px;
            font-weight: 600;
            color: var(--sa-text);
        }

        .fc-upload-copy small {
            font-size: 11px;
            color: var(--sa-muted);
            line-height: 1.45;
        }

        .fc-active-check {
            margin-top: 14px;
        }

        .fc-required {
            color: var(--sa-danger);
        }

        .fc-field-error {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: var(--sa-danger);
        }

        body.fc-drawer-open {
            overflow: hidden;
        }

        /* Settings */
        .fc-settings-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.75fr);
            gap: 22px;
            align-items: start;
        }

        .fc-preview-card {
            position: sticky;
            top: calc(var(--sa-topbar-height) + 24px);
        }

        .fc-preview-media {
            aspect-ratio: 16 / 9;
            border-radius: 10px;
            overflow: hidden;
            background: #F1F5F9;
            border: 1px solid var(--sa-border-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94A3B8;
        }

        .fc-preview-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .fc-preview-copy {
            padding: 16px 0 0;
        }

        .fc-preview-copy strong {
            display: block;
            font-size: 16px;
            font-weight: 700;
            color: var(--sa-text);
        }

        .fc-preview-copy p {
            margin-top: 6px;
            font-size: 12px;
            color: var(--sa-muted);
        }

        .fc-preview-meta {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--sa-border-soft);
        }

        .fc-preview-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: var(--sa-muted);
        }

        .fc-preview-meta .sa-icon {
            color: var(--sa-accent);
        }

        /* Responsive additions */
        @media (max-width: 1200px) {
            .fc-settings-layout {
                grid-template-columns: 1fr;
            }

            .fc-preview-card {
                position: static;
            }

            .fc-topbar-court {
                max-width: 210px;
            }
        }

        @media (max-width: 960px) {
            .fc-hero {
                grid-template-columns: 1fr;
            }

            .fc-hero-media {
                min-height: 220px;
            }

            .fc-overview-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .fc-topbar-court {
                display: none;
            }

            .fc-hero-body {
                padding: 20px;
            }

            .fc-hero-meta {
                grid-template-columns: 1fr;
            }

            .fc-filter-form {
                padding: 18px;
            }

            .fc-filter-field {
                min-width: 100%;
            }

            .fc-filter-actions {
                width: 100%;
            }

            .fc-filter-actions .sa-btn {
                flex: 1;
            }

            .fc-form-grid,
            .fc-form-grid.fc-grid-3 {
                grid-template-columns: 1fr;
            }

            .fc-drawer {
                width: 100vw;
            }

            .fc-drawer-head,
            .fc-drawer-body,
            .fc-drawer-footer {
                padding-left: 18px;
                padding-right: 18px;
            }

            .fc-drawer-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .fc-drawer-footer .sa-btn {
                width: 100%;
            }

            .fc-summary {
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

    </style>
    @stack('styles')
</head>
<body>
    @include('owner.partials.sidebar')
    <div class="sa-sidebar-overlay" id="saSidebarOverlay" aria-hidden="true"></div>

    <div class="sa-main">
        @include('owner.partials.topbar')

        <main class="sa-content" id="saContent">
            @if(session('success'))
                <div class="sa-alert sa-alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('password_success'))
                <div class="sa-alert sa-alert-success" role="status">
                    {{ session('password_success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="sa-alert sa-alert-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (() => {
            const body = document.body;
            const menuButton = document.getElementById('saMenuBtn');
            const overlay = document.getElementById('saSidebarOverlay');
            const searchInput = document.getElementById('saSearch');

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

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    const query = searchInput.value.trim().toLowerCase();
                    const items = document.querySelectorAll('[data-search-item]');

                    items.forEach((item) => {
                        const matches = query === '' || item.textContent.toLowerCase().includes(query);
                        item.hidden = !matches;
                    });
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
