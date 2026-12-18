@extends('layouts.app')

@section('title', 'Checkout - FlavorLand')

@push('styles')
<style>
    body {
        background: #FFFFFF;
        padding-top: 36px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .checkout-page {
        flex: 1;
        width: 100%;
        max-width: 1120px;
        margin: 0 auto;
        padding: 80px 24px 72px;
    }

    .checkout-pagebar {
        margin-bottom: 24px;
    }

    .checkout-pagebar h1 {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--color-text-primary);
    }

    .back-float {
        position: fixed;
        top: 84px;
        left: 2rem;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        padding: 0;
        border-radius: var(--radius-full);
        background: var(--color-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: background var(--transition-fast), transform var(--transition-fast);
    }

    .back-float:hover {
        background: var(--color-primary-medium);
        transform: scale(1.04);
    }

    .back-float:active {
        transform: scale(0.92);
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 420px;
        align-items: start;
        gap: 24px;
    }

    .checkout-panel {
        background: var(--color-bg-secondary);
        border: 1px solid var(--color-border-light);
        border-radius: var(--radius-xl);
        padding: 28px;
        box-shadow: var(--shadow-sm);
    }

    .checkout-panel h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-primary);
        margin-bottom: 20px;
    }

    .checkout-summary {
        position: sticky;
        top: 88px;
    }

    .field {
        margin-bottom: 18px;
    }

    .field label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-text-secondary);
    }

    .field input,
    .field select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-md);
        background: var(--color-bg-secondary);
        color: var(--color-text-primary);
        font-size: 14px;
        transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
    }

    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: var(--color-primary-light);
        box-shadow: 0 0 0 3px #E0F4F9;
    }

    .checkout-submit {
        width: 100%;
        margin-top: 8px;
        padding: 14px;
        font-size: 14px;
    }

    .cart-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--color-border-light);
        font-size: 13px;
    }

    .cart-toolbar label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-weight: 600;
        color: var(--color-text-primary);
    }

    .delete-selected-btn {
        margin-left: auto;
        background: var(--color-error);
        color: var(--color-text-on-primary);
        border-radius: var(--radius-md);
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .delete-selected-btn:disabled {
        background: var(--color-bg-primary);
        color: var(--color-text-muted);
        cursor: not-allowed;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid var(--color-border-light);
    }

    .cart-item-check {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        accent-color: var(--color-primary);
        cursor: pointer;
    }

    .cart-item-info {
        flex: 1;
        min-width: 0;
    }

    .cart-item-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--color-text-primary);
        margin-bottom: 2px;
    }

    .cart-item-price {
        font-size: 13px;
        color: var(--color-text-muted);
    }

    .cart-item-qty {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-full);
        background: var(--color-bg-secondary);
        color: var(--color-text-primary);
        font-weight: 700;
        cursor: pointer;
        transition: background var(--transition-fast), color var(--transition-fast), border-color var(--transition-fast);
    }

    .qty-btn:hover {
        background: var(--color-primary);
        border-color: var(--color-primary);
        color: var(--color-text-on-primary);
    }

    .empty-cart {
        padding: 32px 12px;
        text-align: center;
        font-size: 14px;
        color: var(--color-text-muted);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--color-border-light);
        font-size: 18px;
        font-weight: 700;
        color: var(--color-text-primary);
    }

    .checkout-errors {
        margin-bottom: 20px;
    }

    .checkout-errors ul {
        margin: 0;
        padding-left: 18px;
    }

    .footer {
        background: #EAEBED;
    }

    @media (max-width: 900px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .checkout-summary {
            position: static;
        }
    }

    @media (max-width: 600px) {
        body {
            padding-top: 56px;
        }

        .checkout-page {
            padding: 72px 16px 48px;
        }

        .back-float {
            top: 72px;
            left: 1.25rem;
        }

        .checkout-pagebar h1 {
            font-size: 24px;
        }

        .checkout-panel {
            padding: 20px;
        }

        .cart-toolbar {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')
@include('partials.landing-navbar', ['solid' => true])

<div class="page-content">
<main class="checkout-page">
    <header class="checkout-pagebar">
        <h1>Checkout</h1>
    </header>

    @if ($errors->any())
        <div class="alert alert-error checkout-errors" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-layout">
        <div class="checkout-panel">
            <h2>Data Pemesan</h2>

            <form id="checkoutForm" method="POST" action="{{ route('customer.checkout.process') }}">
                @csrf
                <input type="hidden" name="foodcourt_id" value="{{ $foodcourt->id }}">
                <input type="hidden" name="cart" id="cartData">

                <div class="field">
                    <label for="customer_name">Nama lengkap</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required autocomplete="name">
                </div>

                <div class="field">
                    <label for="table_number">Nomor meja</label>
                    @if ($foodcourt->total_tables > 0)
                        <select id="table_number" name="table_number" required>
                            <option value="" disabled selected>Pilih meja</option>
                            @for ($table = 1; $table <= $foodcourt->total_tables; $table++)
                                <option value="{{ $table }}"{{ old('table_number') == $table ? ' selected' : '' }}>Meja {{ $table }}</option>
                            @endfor
                        </select>
                    @else
                        <input type="text" id="table_number" name="table_number" value="{{ old('table_number') }}" required>
                    @endif
                </div>

                <div class="field">
                    <label for="phone_number">Nomor telepon</label>
                    <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required autocomplete="tel">
                </div>

                <button type="submit" class="btn btn-primary checkout-submit" id="submitBtn">
                    Lanjut ke Pembayaran
                </button>
            </form>
        </div>

        <aside class="checkout-panel checkout-summary" aria-labelledby="order-summary-title">
            <h2 id="order-summary-title">Ringkasan Pesanan</h2>

            <div id="cartItems"></div>

            <div id="cartWarning" class="alert alert-error" role="alert" style="display: none; margin: 14px 0 0;"></div>

            <div class="total-row">
                <span>Total</span>
                <span id="totalAmount">Rp 0</span>
            </div>
        </aside>
    </div>
</main>
</div>

<a href="{{ route('customer.foodcourt', $foodcourt->id) }}" class="back-float" aria-label="Kembali" title="Kembali">
    <img src="{{ asset('icons/Back-Button.svg') }}" alt="" width="18" height="18" aria-hidden="true">
</a>

@include('partials.landing-footer')
@include('partials.footer-reveal')

@push('scripts')
<script>
    const foodcourtId = {{ $foodcourt->id }};
    const soldOutIds = new Set(@json($unavailableMenuIds).map(String));

    function getCart() {
        return JSON.parse(localStorage.getItem('cart_' + foodcourtId) || '[]');
    }

    function saveCart(cart) {
        localStorage.setItem('cart_' + foodcourtId, JSON.stringify(cart));
        displayCart();
    }

    function updateQuantity(itemId, change) {
        let cart = getCart();
        const item = cart.find(i => i.id === itemId);

        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                cart = cart.filter(i => i.id !== itemId);
                selectedIds.delete(String(itemId));
            }
        }

        saveCart(cart);
    }

    const selectedIds = new Set();

    function toggleSelection(itemId, checked) {
        if (checked) {
            selectedIds.add(String(itemId));
        } else {
            selectedIds.delete(String(itemId));
        }
        syncSelectionUI();
    }

    function toggleSelectAll(checked) {
        selectedIds.clear();
        if (checked) {
            getCart().forEach(item => selectedIds.add(String(item.id)));
        }
        displayCart();
    }

    function deleteSelected() {
        const cart = getCart().filter(i => !selectedIds.has(String(i.id)));
        selectedIds.clear();
        saveCart(cart);
    }

    function syncSelectionUI() {
        document.querySelectorAll('.cart-item-check').forEach(box => {
            box.checked = selectedIds.has(box.dataset.id);
        });
        updateToolbar();
    }

    function updateToolbar() {
        const cart = getCart();
        const allBox = document.getElementById('selectAllItems');
        const deleteBtn = document.getElementById('deleteSelectedBtn');

        if (!allBox || !deleteBtn) {
            return;
        }

        allBox.checked = cart.length > 0 && selectedIds.size === cart.length;
        deleteBtn.disabled = selectedIds.size === 0;
        deleteBtn.textContent = selectedIds.size > 0
            ? `Hapus terpilih (${selectedIds.size})`
            : 'Hapus terpilih';
    }

    function displayCart() {
        const cart = getCart();
        const cartItemsDiv = document.getElementById('cartItems');
        const totalAmountSpan = document.getElementById('totalAmount');
        const submitBtn = document.getElementById('submitBtn');
        const warning = document.getElementById('cartWarning');
        const soldOutItems = cart.filter(item => soldOutIds.has(String(item.id)));

        warning.style.display = soldOutItems.length > 0 ? 'flex' : 'none';
        warning.textContent = soldOutItems.length > 0
            ? 'Menu berikut sudah habis: ' + soldOutItems.map(item => item.name).join(', ') + '. Pilih menu lain atau hapus dari keranjang untuk melanjutkan.'
            : '';

        if (cart.length === 0) {
            selectedIds.clear();
            cartItemsDiv.innerHTML = '<div class="empty-cart">Keranjang masih kosong.</div>';
            totalAmountSpan.textContent = 'Rp 0';
            submitBtn.disabled = true;
            return;
        }

        submitBtn.disabled = soldOutItems.length > 0;
        let total = 0;
        let html = `
            <div class="cart-toolbar">
                <label>
                    <input type="checkbox" id="selectAllItems" onchange="toggleSelectAll(this.checked)">
                    Pilih semua
                </label>
                <button type="button" class="delete-selected-btn" id="deleteSelectedBtn" onclick="deleteSelected()">
                    Hapus terpilih
                </button>
            </div>
        `;

        cart.forEach(item => {
            const soldOut = soldOutIds.has(String(item.id));
            const subtotal = item.price * item.quantity;
            if (!soldOut) {
                total += subtotal;
            }

            html += `
                <div class="cart-item">
                    <input type="checkbox" class="cart-item-check" data-id="${item.id}"
                        onchange="toggleSelection(${item.id}, this.checked)"
                        ${selectedIds.has(String(item.id)) ? 'checked' : ''}>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}${soldOut ? ' <span style="color: var(--color-error); font-weight: 600;">(Habis)</span>' : ''}</div>
                        <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button type="button" class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button type="button" class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;
        });

        cartItemsDiv.innerHTML = html;
        totalAmountSpan.textContent = 'Rp ' + total.toLocaleString('id-ID');
        updateToolbar();
    }

    document.getElementById('checkoutForm').addEventListener('submit', function (e) {
        const cart = getCart();
        document.getElementById('cartData').value = JSON.stringify(cart);
    });

    displayCart();
</script>
@endpush
@endsection
