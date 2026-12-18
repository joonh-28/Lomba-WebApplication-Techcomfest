<?php

use App\Models\Foodcourt;
use App\Models\Merchant;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('merchant route returns 404 when the merchant belongs to another food court', function () {
    $foodcourtA = Foodcourt::create(['name' => 'Foodcourt A', 'location' => 'Jakarta']);
    $foodcourtB = Foodcourt::create(['name' => 'Foodcourt B', 'location' => 'Bandung']);
    $merchantB = Merchant::create([
        'foodcourt_id' => $foodcourtB->id,
        'name' => 'Gerai B',
    ]);

    $this->get(route('customer.merchant', [
        'foodcourtId' => $foodcourtA->id,
        'merchantId' => $merchantB->id,
    ]))->assertNotFound();
});

test('merchant page returns 404 when the merchant is inactive', function () {
    $foodcourt = Foodcourt::create(['name' => 'Foodcourt A', 'location' => 'Jakarta']);
    $merchant = Merchant::create([
        'foodcourt_id' => $foodcourt->id,
        'name' => 'Gerai Tutup',
        'is_active' => false,
    ]);

    $this->get(route('customer.merchant', [
        'foodcourtId' => $foodcourt->id,
        'merchantId' => $merchant->id,
    ]))->assertNotFound();
});

test('merchant page returns 404 when the food court is inactive', function () {
    $foodcourt = Foodcourt::create(['name' => 'Foodcourt A', 'location' => 'Jakarta', 'is_active' => false]);
    $merchant = Merchant::create([
        'foodcourt_id' => $foodcourt->id,
        'name' => 'Gerai A',
    ]);

    $this->get(route('customer.merchant', [
        'foodcourtId' => $foodcourt->id,
        'merchantId' => $merchant->id,
    ]))->assertNotFound();
});
