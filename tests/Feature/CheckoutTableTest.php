<?php

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeCheckoutTableFixtures(int $totalTables = 5): array
{
    $foodcourt = Foodcourt::create([
        'name' => 'FlavorLand',
        'location' => 'Jakarta',
        'total_tables' => $totalTables,
    ]);
    $merchant = Merchant::create([
        'foodcourt_id' => $foodcourt->id,
        'name' => 'Gerai',
    ]);
    $menuItem = MenuItem::create([
        'merchant_id' => $merchant->id,
        'name' => 'Nasi Goreng',
        'category' => 'makanan',
        'price' => 20000,
        'is_available' => true,
    ]);

    return [$foodcourt, $menuItem];
}

test('checkout accepts a valid numeric table number', function () {
    [$foodcourt, $menuItem] = makeCheckoutTableFixtures(5);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '3',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertRedirect();

    expect(Order::where('table_number', '3')->exists())->toBeTrue();
});

test('checkout accepts a custom non-numeric table number', function () {
    [$foodcourt, $menuItem] = makeCheckoutTableFixtures(5);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => 'VIP-2',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertRedirect();

    expect(Order::where('table_number', 'VIP-2')->exists())->toBeTrue();
});

test('checkout rejects a menu item that is no longer available and creates no order', function () {
    [$foodcourt, $menuItem] = makeCheckoutTableFixtures(5);
    $menuItem->update(['is_available' => false]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '1',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});

test('checkout lets the customer pick a table from the configured table count', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta', 'total_tables' => 3]);

    $this->get(route('customer.checkout', ['foodcourt_id' => $foodcourt->id]))
        ->assertOk()
        ->assertSee('<option value="1">Table 1</option>', false)
        ->assertSee('<option value="3">Table 3</option>', false)
        ->assertDontSee('<option value="4">', false);
});

test('checkout rejects a table number above the configured table count', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta', 'total_tables' => 3]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '4',
        'phone_number' => '08123456789',
        'cart' => json_encode([['id' => 1, 'name' => 'Nasi Goreng', 'price' => 20000, 'quantity' => 1]]),
    ])->assertSessionHasErrors('table_number');
});

test('checkout rejects an inactive food court and creates no order', function () {
    [$foodcourt, $menuItem] = makeCheckoutTableFixtures(5);
    $foodcourt->update(['is_active' => false]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '1',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertSessionHasErrors('foodcourt');

    expect(Order::count())->toBe(0);
});

test('checkout rejects an inactive merchant and creates no order', function () {
    [$foodcourt, $menuItem] = makeCheckoutTableFixtures(5);
    $menuItem->merchant->update(['is_active' => false]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '1',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});

test('checkout rejects menu items that belong to another food court', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $otherFoodcourt = Foodcourt::create(['name' => 'OtherLand', 'location' => 'Bandung']);

    $merchant = Merchant::create(['foodcourt_id' => $otherFoodcourt->id, 'name' => 'Gerai Lain']);
    $menuItem = MenuItem::create([
        'merchant_id' => $merchant->id,
        'name' => 'Nasi Goreng',
        'price' => 20000,
        'is_available' => true,
    ]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '1',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});
