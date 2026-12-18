<?php

use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeSuperadmin(): User
{
    return User::factory()->create(['role' => 'superadmin']);
}

test('foodcourts manage page renders directory, summary, and admin details', function () {
    $superadmin = makeSuperadmin();
    $foodcourt = Foodcourt::create([
        'name' => 'Food Court Bandung',
        'location' => 'Bandung',
        'address' => 'Jl. Braga No. 1',
        'open_time' => '09:00',
        'close_time' => '21:00',
        'total_tables' => 12,
        'is_active' => true,
    ]);
    $owner = User::factory()->create([
        'name' => 'Admin Bandung',
        'email' => 'admin.bandung@example.com',
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
    ]);
    Merchant::create([
        'foodcourt_id' => $foodcourt->id,
        'name' => 'Tenant Bandung',
        'is_active' => true,
    ]);

    $this->actingAs($superadmin)
        ->get(route('superadmin.foodcourts.index'))
        ->assertOk()
        ->assertSee('Foodcourts Manage')
        ->assertSee('Food Court Directory')
        ->assertSee('Total Registered Tables')
        ->assertSee('Food Court Bandung')
        ->assertSee('FC-'.str_pad((string) $foodcourt->id, 3, '0', STR_PAD_LEFT))
        ->assertSee('09:00')
        ->assertSee('21:00')
        ->assertSee('12 tables')
        ->assertSee($owner->name)
        ->assertSee($owner->email);
});

test('food court and admin account can be created from the drawer payload', function () {
    $superadmin = makeSuperadmin();

    $response = $this->actingAs($superadmin)
        ->from(route('superadmin.foodcourts.index', ['create' => 1]))
        ->post(route('superadmin.foodcourts.store'), [
            'form_context' => 'create',
            'name' => 'Food Court Surabaya',
            'location' => 'Surabaya',
            'address' => 'Jl. Tunjungan No. 5',
            'description' => 'New food court in Surabaya.',
            'open_time' => '10:00',
            'close_time' => '22:00',
            'total_tables' => 20,
            'is_active' => '1',
            'owner_name' => 'Admin Surabaya',
            'owner_email' => 'admin.surabaya@example.com',
            'owner_password' => 'password123',
        ]);

    $response->assertRedirect(route('superadmin.foodcourts.index'));

    $foodcourt = Foodcourt::where('name', 'Food Court Surabaya')->firstOrFail();
    $owner = User::where('email', 'admin.surabaya@example.com')->firstOrFail();

    expect($foodcourt->location)->toBe('Surabaya')
        ->and(str_starts_with((string) $foodcourt->open_time, '10:00'))->toBeTrue()
        ->and(str_starts_with((string) $foodcourt->close_time, '22:00'))->toBeTrue()
        ->and($foodcourt->total_tables)->toBe(20)
        ->and($foodcourt->is_active)->toBeTrue()
        ->and($owner->role)->toBe('owner')
        ->and($owner->foodcourt_id)->toBe($foodcourt->id)
        ->and(Hash::check('password123', $owner->password))->toBeTrue();
});

test('food court details and admin account can be updated from the edit drawer', function () {
    $superadmin = makeSuperadmin();
    $foodcourt = Foodcourt::create([
        'name' => 'Old Food Court',
        'location' => 'Old City',
        'total_tables' => 4,
        'is_active' => true,
    ]);
    $owner = User::factory()->create([
        'name' => 'Old Admin',
        'email' => 'old.admin@example.com',
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
    ]);

    $response = $this->actingAs($superadmin)
        ->from(route('superadmin.foodcourts.index', ['edit' => $foodcourt->id]))
        ->put(route('superadmin.foodcourts.update', $foodcourt->id), [
            'form_context' => 'edit',
            'foodcourt_id' => $foodcourt->id,
            'name' => 'Updated Food Court',
            'location' => 'Bandung',
            'address' => 'Jl. Baru No. 8',
            'description' => 'Updated description.',
            'open_time' => '08:30',
            'close_time' => '20:30',
            'total_tables' => 16,
            'is_active' => '1',
            'owner_name' => 'Updated Admin',
            'owner_email' => 'updated.admin@example.com',
            'owner_password' => '',
        ]);

    $response->assertRedirect(route('superadmin.foodcourts.index'));

    expect($foodcourt->fresh())
        ->name->toBe('Updated Food Court')
        ->location->toBe('Bandung')
        ->total_tables->toBe(16);

    expect($owner->fresh())
        ->name->toBe('Updated Admin')
        ->email->toBe('updated.admin@example.com');

    expect(Hash::check('password', $owner->fresh()->password))->toBeTrue();
});

test('food court status can be toggled from the directory', function () {
    $superadmin = makeSuperadmin();
    $foodcourt = Foodcourt::create([
        'name' => 'Toggle Food Court',
        'location' => 'Jakarta',
        'is_active' => true,
    ]);

    $this->actingAs($superadmin)
        ->from(route('superadmin.foodcourts.index'))
        ->patch(route('superadmin.foodcourts.toggle', $foodcourt->id))
        ->assertRedirect(route('superadmin.foodcourts.index'));

    expect($foodcourt->fresh()->is_active)->toBeFalse();
});
