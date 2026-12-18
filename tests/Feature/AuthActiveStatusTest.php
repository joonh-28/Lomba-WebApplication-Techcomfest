<?php

use App\Models\Foodcourt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('inactive user cannot log in', function () {
    $user = User::factory()->create([
        'email' => 'inactive@example.com',
        'password' => Hash::make('password'),
        'role' => 'owner',
        'is_active' => false,
    ]);

    $this->post(route('login.post'), [
        'email' => $user->email,
        'password' => 'password',
        'role' => 'owner',
    ])->assertSessionHasErrors(['email' => 'Akun Anda telah dinonaktifkan.']);

    $this->assertGuest();
});

test('user deactivated mid-session is logged out on the next request', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $user = User::factory()->create([
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
    ]);

    $this->actingAs($user)->get(route('owner.dashboard'))->assertOk();

    $user->update(['is_active' => false]);

    $this->actingAs($user->fresh())
        ->get(route('owner.dashboard'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
