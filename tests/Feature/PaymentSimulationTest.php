<?php

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makePaymentFixtures(): array
{
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta', 'total_tables' => 5]);
    $kfc = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'KFC']);
    $truffle = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Truffle']);

    $burger = MenuItem::create([
        'merchant_id' => $kfc->id,
        'name' => 'Burger',
        'category' => 'makanan',
        'price' => 25000,
        'is_available' => true,
    ]);
    $pasta = MenuItem::create([
        'merchant_id' => $truffle->id,
        'name' => 'Pasta',
        'category' => 'makanan',
        'price' => 40000,
        'is_available' => true,
    ]);

    return [$foodcourt, $kfc, $truffle, $burger, $pasta];
}

function placeSplitOrder(Foodcourt $foodcourt, MenuItem ...$items): Order
{
    $cart = collect($items)->map(fn (MenuItem $item) => [
        'id' => $item->id,
        'name' => $item->name,
        'price' => $item->price,
        'quantity' => 1,
    ])->all();

    test()->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '3',
        'phone_number' => '08123456789',
        'cart' => json_encode($cart),
    ])->assertRedirect();

    return Order::latest('id')->firstOrFail();
}

function merchantManager(Merchant $merchant): User
{
    return User::factory()->create([
        'name' => 'Manager '.$merchant->name,
        'email' => strtolower($merchant->name).'@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);
}

test('checkout creates an unpaid order and sends the customer to the payment page', function () {
    [$foodcourt, , , $burger, $pasta] = makePaymentFixtures();

    $order = placeSplitOrder($foodcourt, $burger, $pasta);

    expect($order->payment_status)->toBe('pending')
        ->and($order->paid_at)->toBeNull()
        ->and($order->total_amount)->toBe('65000.00');

    $this->get(route('customer.order.payment', $order->order_number))
        ->assertOk()
        ->assertSee('Mode simulasi pembayaran')
        ->assertSee('KFC')
        ->assertSee('Truffle');
});

test('simulated successful payment marks the order paid', function () {
    [$foodcourt, , , $burger, $pasta] = makePaymentFixtures();
    $order = placeSplitOrder($foodcourt, $burger, $pasta);

    $this->post(route('customer.order.payment.process', $order->order_number), ['result' => 'paid'])
        ->assertRedirect(route('customer.order.track', $order->order_number));

    $order->refresh();

    expect($order->payment_status)->toBe('paid')
        ->and($order->paid_at)->not->toBeNull();
});

test('simulated failed payment deletes the order and returns to the foodcourt page', function () {
    [$foodcourt, , , $burger, $pasta] = makePaymentFixtures();
    $order = placeSplitOrder($foodcourt, $burger, $pasta);

    $this->post(route('customer.order.payment.process', $order->order_number), ['result' => 'failed'])
        ->assertRedirect(route('customer.foodcourt', $foodcourt->id));

    expect(Order::find($order->id))->toBeNull()
        ->and($order->orderItems()->count())->toBe(0);
});

test('a paid cart is split between merchants and each merchant only sees their own balance', function () {
    [$foodcourt, $kfc, $truffle, $burger, $pasta] = makePaymentFixtures();
    $order = placeSplitOrder($foodcourt, $burger, $pasta);

    $kfcManager = merchantManager($kfc);
    $truffleManager = merchantManager($truffle);

    // Unpaid orders are not shown to merchants yet.
    $this->actingAs($kfcManager)->get(route('merchant.dashboard'))
        ->assertOk()
        ->assertSee('Rp 0')
        ->assertDontSee($order->order_number);

    $this->post(route('customer.order.payment.process', $order->order_number), ['result' => 'paid']);

    $this->actingAs($kfcManager)->get(route('merchant.dashboard'))
        ->assertOk()
        ->assertSee('Rp 25.000')
        ->assertDontSee('Rp 40.000');

    $this->actingAs($truffleManager)->get(route('merchant.dashboard'))
        ->assertOk()
        ->assertSee('Rp 40.000')
        ->assertDontSee('Rp 25.000');

    $this->actingAs($kfcManager)->get(route('merchant.orders'))
        ->assertOk()
        ->assertSee($order->order_number)
        ->assertSee('Burger')
        ->assertDontSee('Pasta');
});
