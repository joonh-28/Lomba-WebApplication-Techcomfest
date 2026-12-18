<?php

use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('sensitive user fields cannot be mass assigned', function () {
    $user = User::create([
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => Hash::make('password'),
        'role' => 'superadmin',
        'merchant_id' => 999,
        'foodcourt_id' => 999,
    ]);

    expect($user->fresh()->role)->toBe('merchant')
        ->and($user->fresh()->merchant_id)->toBeNull()
        ->and($user->fresh()->foodcourt_id)->toBeNull();
});

test('menu item upload rejects svg files', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);
    $user = User::factory()->create(['role' => 'merchant', 'merchant_id' => $merchant->id]);

    $this->actingAs($user)->post(route('merchant.menu.store'), [
        'name' => 'Nasi Goreng',
        'price' => 20000,
        'category' => 'makanan',
        'image' => UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml'),
    ])->assertSessionHasErrors('image');
});

test('login is rate limited after five attempts', function () {
    $payload = [
        'email' => 'nobody@example.com',
        'password' => 'wrong-password',
        'role' => 'owner',
    ];

    foreach (range(1, 5) as $attempt) {
        $this->post(route('login.post'), $payload)->assertStatus(302);
    }

    $this->post(route('login.post'), $payload)->assertStatus(429);
});
