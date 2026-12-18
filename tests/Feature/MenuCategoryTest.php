<?php

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('menu category is persisted and can be filtered in the merchant menu page', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);

    $user = User::factory()->create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    MenuItem::create([
        'merchant_id' => $merchant->id,
        'name' => 'Es Teh',
        'category' => 'minuman',
        'price' => 5000,
    ]);
    MenuItem::create([
        'merchant_id' => $merchant->id,
        'name' => 'Nasi Goreng',
        'category' => 'makanan',
        'price' => 20000,
    ]);

    $this->actingAs($user)
        ->get(route('merchant.menu.index', ['category' => 'minuman']))
        ->assertOk()
        ->assertSee('Es Teh')
        ->assertDontSee('Nasi Goreng');
});

test('menu items with a null category are shown in the all categories tab', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);
    $user = User::factory()->create([
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    MenuItem::create([
        'merchant_id' => $merchant->id,
        'name' => 'Menu Lama',
        'category' => null,
        'price' => 10000,
    ]);

    $this->actingAs($user)
        ->get(route('merchant.menu.index'))
        ->assertOk()
        ->assertSee('Menu Lama');
});
