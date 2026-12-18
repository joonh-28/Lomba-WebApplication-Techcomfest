<?php

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeOrder(string ...$itemStatuses): Order
{
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);
    $menuItem = MenuItem::create(['merchant_id' => $merchant->id, 'name' => 'Nasi Goreng', 'price' => 20000]);

    $order = Order::create([
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '12',
        'phone_number' => '08123456789',
        'total_amount' => 20000 * count($itemStatuses),
        'payment_status' => 'paid',
        'paid_at' => now(),
    ]);

    foreach ($itemStatuses as $status) {
        OrderItem::create([
            'order_id' => $order->id,
            'merchant_id' => $merchant->id,
            'menu_item_id' => $menuItem->id,
            'menu_name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
            'subtotal' => $menuItem->price,
            'status' => $status,
        ]);
    }

    return $order;
}

test('merchant bulk status advances only items in the expected state', function () {
    $order = makeOrder('pending', 'accepted');
    $merchant = Merchant::first();

    $user = User::factory()->create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    $this->actingAs($user)
        ->patch(route('merchant.orders.bulk-status', $order->id), ['status' => 'accepted'])
        ->assertRedirect();

    expect($order->orderItems()->where('status', 'accepted')->count())->toBe(2)
        ->and($order->orderItems()->where('status', 'pending')->count())->toBe(0);
});

test('merchant status updates keep the order status in sync with its items', function () {
    $order = makeOrder('pending', 'pending');
    $items = $order->orderItems()->orderBy('id')->get();

    $user = User::factory()->create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => 'password',
        'role' => 'merchant',
        'merchant_id' => $items->first()->merchant_id,
    ]);

    $this->actingAs($user)
        ->patch(route('merchant.orders.update-status', $items[0]->id), ['status' => 'completed'])
        ->assertRedirect();

    expect($order->fresh()->order_status)->toBe('pending');

    $this->actingAs($user)
        ->patch(route('merchant.orders.update-status', $items[1]->id), ['status' => 'completed'])
        ->assertRedirect();

    expect($order->fresh()->order_status)->toBe('completed');
});

test('cancelled order appears in the cancelled tab only', function () {
    $order = makeOrder('pending');
    $order->update(['order_status' => 'cancelled']);
    $merchant = $order->orderItems()->first()->merchant;

    $user = User::factory()->create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    $this->actingAs($user)
        ->get(route('merchant.orders', ['status' => 'cancelled']))
        ->assertOk()
        ->assertSee($order->order_number);

    $this->actingAs($user)
        ->get(route('merchant.orders', ['status' => 'pending']))
        ->assertOk()
        ->assertDontSee($order->order_number);
});

test('merchant can cancel a pending order and sync keeps it cancelled', function () {
    $order = makeOrder('pending');
    $merchant = $order->orderItems()->first()->merchant;

    $user = User::factory()->create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    $this->actingAs($user)
        ->patch(route('merchant.orders.cancel', $order->id))
        ->assertRedirect();

    expect($order->fresh()->order_status)->toBe('cancelled');

    $order->fresh()->syncOrderStatus();

    expect($order->fresh()->order_status)->toBe('cancelled');
});

test('merchant cannot cancel an order that is already processed', function () {
    $order = makeOrder('processing');
    $order->update(['order_status' => 'processing']);
    $merchant = $order->orderItems()->first()->merchant;

    $user = User::factory()->create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    $this->actingAs($user)
        ->patch(route('merchant.orders.cancel', $order->id))
        ->assertSessionHasErrors('order');

    expect($order->fresh()->order_status)->toBe('processing');
});

test('customer can cancel a pending order and it is no longer active', function () {
    $order = makeOrder('pending');

    $this->patch(route('customer.order.cancel', $order->order_number))
        ->assertRedirect(route('customer.order.track', $order->order_number));

    expect($order->fresh()->order_status)->toBe('cancelled');

    $this->getJson(route('customer.order.status', $order->order_number))
        ->assertOk()
        ->assertJson(['active' => false]);
});

test('customer cannot cancel an order that is already accepted', function () {
    $order = makeOrder('accepted');
    $order->update(['order_status' => 'accepted']);

    $this->patch(route('customer.order.cancel', $order->order_number))
        ->assertSessionHasErrors('order');

    expect($order->fresh()->order_status)->toBe('accepted');
});

test('order is still active while any item is not completed', function () {
    $order = makeOrder('completed', 'processing');

    $this->getJson(route('customer.order.status', $order->order_number))
        ->assertOk()
        ->assertJson(['active' => true]);
});

test('order is no longer active once every item is completed', function () {
    $order = makeOrder('completed', 'completed');

    $this->getJson(route('customer.order.status', $order->order_number))
        ->assertOk()
        ->assertJson(['active' => false]);
});

test('unknown order number is reported as not active', function () {
    $this->getJson(route('customer.order.status', 'ORD-UNKNOWN'))
        ->assertOk()
        ->assertJson(['active' => false]);
});

test('active orders endpoint lists only in-progress orders in the requested order', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);
    $menuItem = MenuItem::create(['merchant_id' => $merchant->id, 'name' => 'Nasi Goreng', 'price' => 20000]);

    $pending = Order::create([
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '12',
        'phone_number' => '08123456789',
        'total_amount' => 20000,
    ]);
    OrderItem::create([
        'order_id' => $pending->id,
        'merchant_id' => $merchant->id,
        'menu_item_id' => $menuItem->id,
        'menu_name' => $menuItem->name,
        'price' => $menuItem->price,
        'quantity' => 1,
        'subtotal' => $menuItem->price,
        'status' => 'pending',
    ]);

    $completed = Order::create([
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '13',
        'phone_number' => '08123456789',
        'total_amount' => 20000,
    ]);
    OrderItem::create([
        'order_id' => $completed->id,
        'merchant_id' => $merchant->id,
        'menu_item_id' => $menuItem->id,
        'menu_name' => $menuItem->name,
        'price' => $menuItem->price,
        'quantity' => 1,
        'subtotal' => $menuItem->price,
        'status' => 'completed',
    ]);

    $processing = Order::create([
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '14',
        'phone_number' => '08123456789',
        'total_amount' => 20000,
    ]);
    OrderItem::create([
        'order_id' => $processing->id,
        'merchant_id' => $merchant->id,
        'menu_item_id' => $menuItem->id,
        'menu_name' => $menuItem->name,
        'price' => $menuItem->price,
        'quantity' => 1,
        'subtotal' => $menuItem->price,
        'status' => 'processing',
    ]);

    $this->getJson(route('customer.orders.status', [
        'numbers' => implode(',', [
            $pending->order_number,
            $completed->order_number,
            'ORD-UNKNOWN',
            $processing->order_number,
        ]),
    ]))
        ->assertOk()
        ->assertJsonCount(2, 'orders')
        ->assertJsonPath('orders.0.order_number', $pending->order_number)
        ->assertJsonPath('orders.0.foodcourt_name', 'FlavorLand')
        ->assertJsonPath('orders.0.customer_name', 'Budi')
        ->assertJsonPath('orders.0.table_number', '12')
        ->assertJsonPath('orders.0.phone_number', '08123456789')
        ->assertJsonPath('orders.1.order_number', $processing->order_number)
        ->assertJsonPath('orders.1.foodcourt_name', 'FlavorLand');
});
