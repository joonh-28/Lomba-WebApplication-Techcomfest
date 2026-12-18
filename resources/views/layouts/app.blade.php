<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FlavorLand - Pesan Makanan Online')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --color-primary: #006989;
            --color-primary-medium: #007090;
            --color-primary-light: #01A7C2;
            --color-secondary: #A3BAC3;
            --color-bg-primary: #EAEBED;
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

            /* Page-level token aliases (used by landing/checkout/dashboard styles) */
            --primary-dark: var(--color-primary);
            --primary-medium: var(--color-primary-medium);
            --surface-white: var(--color-bg-secondary);
            --bg-main: var(--color-bg-primary);
            --text-primary: var(--color-text-primary);
            --text-secondary: var(--color-text-secondary);
            --text-muted: var(--color-text-muted);
            --text-on-primary: var(--color-text-on-primary);
            --text-on-accent: var(--color-text-on-primary);
            --border-primary: var(--color-border);
            --border-light: var(--color-border-light);
            --neutral-slate: var(--color-secondary);
            --accent-cta: var(--color-primary-light);
            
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
            --transition-slow: 350ms ease;
        }

        html {
            font-size: 16px;
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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

        button,
        input,
        select,
        textarea {
            font-family: inherit;
            font-size: inherit;
            border: none;
            background: none;
            cursor: pointer;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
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

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-lg);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .alert-success {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .alert-error {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        /* Footer */
        .footer {
            background: var(--color-bg-primary);
            border-top: 1px solid var(--color-border-light);
            padding: 40px 0 24px;
            margin-top: auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 32px;
        }

        .footer-brand .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 20px;
            color: var(--color-primary);
            margin-bottom: 16px;
        }

        /* Same wordmark as the landing navbar (scrolled state, since the footer is light) */
        .footer-brand .logo.footer-logo {
            gap: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1;
            color: #084C61;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        .footer-logo-flavor {
            color: #00B4D8;
        }

        .footer-logo-land {
            color: #2EC4B6;
        }

        .footer-tagline {
            font-size: 13px;
            line-height: 1.7;
            color: var(--color-text-secondary);
            max-width: 300px;
            margin-bottom: 20px;
        }

        .footer-nav-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--color-text-primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .footer-nav-col ul {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .footer-nav-col a {
            font-size: 13px;
            color: var(--color-text-secondary);
            transition: color var(--transition-fast);
        }

        .footer-nav-col a:hover {
            color: var(--color-primary);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 24px;
            border-top: 1px solid var(--color-border-light);
            flex-wrap: wrap;
            gap: 16px;
        }

        .copyright {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        .footer-legal {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px 24px;
        }

        .footer-legal a {
            font-size: 13px;
            color: var(--color-text-muted);
            transition: color var(--transition-fast);
        }

        .footer-legal a:hover {
            color: var(--color-primary);
        }

        /* Active order floating button + list */
        .active-order-button {
            position: fixed;
            top: 84px;
            right: 2rem;
            z-index: 1000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            padding: 0;
            border-radius: var(--radius-full);
            background: var(--color-primary-medium);
            color: var(--color-text-on-primary);
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-fast);
        }

        .active-order-button[hidden],
        .active-order-panel[hidden] {
            display: none;
        }

        .active-order-button:hover {
            box-shadow: var(--shadow-xl);
            transform: translateY(-2px);
        }

        .active-order-button:active {
            transform: scale(0.92);
        }

        .active-order-panel {
            position: fixed;
            top: 142px;
            right: 2rem;
            z-index: 1001;
            width: min(360px, calc(100vw - 2.5rem));
            max-height: min(60vh, 480px);
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 1rem;
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
        }

        .active-order-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            color: var(--color-text-primary);
        }

        .active-order-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: var(--radius-full);
            color: var(--color-text-muted);
            font-size: 14px;
            line-height: 1;
        }

        .active-order-close:hover {
            background: var(--color-bg-tertiary);
            color: var(--color-text-primary);
        }

        .active-order-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            overflow-y: auto;
        }

        .active-order-card {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 12px 14px;
            background: var(--color-bg-tertiary);
            border: 1px solid var(--color-border-light);
            border-radius: var(--radius-md);
            transition: all var(--transition-fast);
        }

        .active-order-card:hover {
            background: #E0F4F9;
            border-color: var(--color-primary-light);
        }

        .active-order-card-name {
            font-weight: 600;
            color: var(--color-text-primary);
        }

        .active-order-card-meta {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        .active-order-card-foodcourt {
            font-size: 12px;
            font-weight: 600;
            color: var(--color-primary-medium);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .active-order-empty {
            padding: 14px 4px;
            text-align: center;
            font-size: 13px;
            color: var(--color-text-muted);
        }

        @media (max-width: 600px) {
            .active-order-button {
                top: 72px;
                right: 1.25rem;
            }

            .active-order-panel {
                top: 128px;
                right: 1.25rem;
                width: calc(100vw - 2.5rem);
            }
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .footer-brand {
                grid-column: auto;
            }
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 16px;
            }
            .btn {
                padding: 12px 20px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    @unless (request()->routeIs('login', 'password.reset'))
    <button type="button" id="active-order-button" class="active-order-button" aria-label="Status Pesanan" title="Status Pesanan" aria-expanded="false" aria-controls="active-order-panel"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-text" aria-hidden="true"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2" /><path d="M9 12h6" /><path d="M9 16h6" /></svg></button>
    <div id="active-order-panel" class="active-order-panel" role="region" aria-label="Daftar pesanan aktif" hidden>
        <div class="active-order-panel-header">
            <strong>Pesanan Aktif</strong>
            <button type="button" id="active-order-close" class="active-order-close" aria-label="Tutup daftar pesanan">✕</button>
        </div>
        <div id="active-order-list" class="active-order-list"></div>
    </div>
    @endunless

    @stack('scripts')

    <script>
        // Floating shortcut listing every order still in progress.
        (function () {
            const button = document.getElementById('active-order-button');
            const panel = document.getElementById('active-order-panel');
            const list = document.getElementById('active-order-list');
            const closeButton = document.getElementById('active-order-close');
            const storageKey = 'active_order_numbers';

            if (!button || !panel || !list) {
                return;
            }

            // Older builds stored a single order number; fold it into the list.
            const legacyOrderNumber = localStorage.getItem('active_order_number');
            const storedOrderNumbers = JSON.parse(localStorage.getItem(storageKey) || '[]');
            const orderNumbers = [...new Set([
                ...(Array.isArray(storedOrderNumbers) ? storedOrderNumbers : []),
                ...(legacyOrderNumber ? [legacyOrderNumber] : []),
            ])];
            localStorage.removeItem('active_order_number');
            localStorage.setItem(storageKey, JSON.stringify(orderNumbers));

            const setOpen = (open) => {
                panel.hidden = !open;
                button.setAttribute('aria-expanded', String(open));
            };

            const renderOrders = (orders) => {
                list.replaceChildren();

                if (!orders.length) {
                    const empty = document.createElement('p');
                    empty.className = 'active-order-empty';
                    empty.textContent = 'Belum ada pesanan';
                    list.append(empty);
                    return;
                }

                orders.forEach(order => {
                    const card = document.createElement('a');
                    card.className = 'active-order-card';
                    card.href = order.url;

                    const foodcourt = document.createElement('span');
                    foodcourt.className = 'active-order-card-foodcourt';
                    foodcourt.textContent = order.foodcourt_name || 'Foodcourt';

                    const name = document.createElement('span');
                    name.className = 'active-order-card-name';
                    name.textContent = order.customer_name;

                    const meta = document.createElement('span');
                    meta.className = 'active-order-card-meta';
                    meta.textContent = `Meja ${order.table_number} · ${order.phone_number}`;

                    card.append(foodcourt, name, meta);
                    list.append(card);
                });
            };

            const loadOrders = () => {
                const numbers = JSON.parse(localStorage.getItem(storageKey) || '[]');

                if (!numbers.length) {
                    renderOrders([]);
                    return Promise.resolve([]);
                }

                return fetch('{{ route('customer.orders.status') }}?numbers=' + encodeURIComponent(numbers.join(',')))
                    .then(response => response.ok ? response.json() : { orders: [] })
                    .then(data => {
                        const orders = Array.isArray(data.orders) ? data.orders : [];
                        const activeNumbers = orders.map(order => order.order_number);

                        // Merge: keep numbers added after fetch started (not in original `numbers`),
                        // then the active numbers in the order they were requested.
                        const current = JSON.parse(localStorage.getItem(storageKey) || '[]');
                        const requestedSet = new Set(numbers);
                        const newlyAdded = current.filter(n => !requestedSet.has(n));
                        const merged = [...newlyAdded, ...activeNumbers];

                        if (merged.length) {
                            localStorage.setItem(storageKey, JSON.stringify(merged.slice(0, 20)));
                        } else {
                            localStorage.removeItem(storageKey);
                        }

                        renderOrders(orders);
                        return orders;
                    })
                    .catch(() => {
                        renderOrders([]);
                        return [];
                    });
            };

            button.addEventListener('click', () => {
                if (!panel.hidden) {
                    setOpen(false);
                    return;
                }

                loadOrders().then(() => setOpen(true));
            });

            closeButton.addEventListener('click', () => setOpen(false));

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    setOpen(false);
                }
            });

            loadOrders();
        })();
    </script>
</body>
</html>