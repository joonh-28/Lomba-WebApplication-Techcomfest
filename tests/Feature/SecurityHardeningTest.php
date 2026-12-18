<?php

use App\Models\AuditLog;
use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

function makeFoodcourtOrder(): Order
{
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);

    return Order::create([
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '12',
        'phone_number' => '08123456789',
        'total_amount' => 20000,
    ]);
}

test('order numbers are random and not derived from a timestamp-only token', function () {
    $first = makeFoodcourtOrder();
    $second = makeFoodcourtOrder();

    expect($first->order_number)->toMatch('/^ORD-\d{6}-[A-Z0-9]{10}$/')
        ->and($second->order_number)->toMatch('/^ORD-\d{6}-[A-Z0-9]{10}$/')
        ->and($first->order_number)->not->toBe($second->order_number);
});

test('password reset link is sent to a registered user', function () {
    Notification::fake();
    $user = User::factory()->create(['role' => 'owner']);

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('password reset link request does not reveal whether an email exists', function () {
    Notification::fake();

    $this->post(route('password.email'), ['email' => 'unknown@example.com'])
        ->assertSessionHas('status');

    Notification::assertNothingSent();
});

test('password can be reset with a valid token', function () {
    $user = User::factory()->create(['role' => 'merchant', 'password' => Hash::make('old-password')]);
    $token = Password::createToken($user);

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertRedirect(route('login'));

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
});

test('foodcourt deletion by a superadmin is audited', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin']);
    $foodcourt = Foodcourt::create(['name' => 'Deleted Court', 'location' => 'Jakarta']);

    $this->actingAs($superadmin)
        ->delete(route('superadmin.foodcourts.destroy', $foodcourt->id))
        ->assertRedirect(route('superadmin.foodcourts.index'));

    $log = AuditLog::where('action', 'foodcourt.deleted')->firstOrFail();

    expect($log->user_id)->toBe($superadmin->id)
        ->and($log->target_type)->toBe(Foodcourt::class)
        ->and($log->target_id)->toBe($foodcourt->id)
        ->and($log->metadata['name'])->toBe('Deleted Court');
});

test('merchant deletion by an owner is audited', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $owner = User::factory()->create(['role' => 'owner', 'foodcourt_id' => $foodcourt->id]);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);

    $this->actingAs($owner)
        ->delete(route('owner.merchants.destroy', $merchant->id))
        ->assertRedirect(route('owner.merchants.index'));

    $log = AuditLog::where('action', 'merchant.deleted')->firstOrFail();

    expect($log->user_id)->toBe($owner->id)
        ->and($log->target_type)->toBe(Merchant::class)
        ->and($log->target_id)->toBe($merchant->id)
        ->and($log->metadata['name'])->toBe('Gerai');
});

test('admin password reset is audited', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin']);
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $owner = User::factory()->create([
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
        'email' => 'owner@example.com',
    ]);

    $this->actingAs($superadmin)
        ->put(route('superadmin.foodcourts.update', $foodcourt->id), [
            'form_context' => 'edit',
            'name' => 'FlavorLand',
            'location' => 'Jakarta',
            'owner_name' => $owner->name,
            'owner_email' => $owner->email,
            'owner_password' => 'new-password-123',
        ])->assertRedirect(route('superadmin.foodcourts.index'));

    $log = AuditLog::where('action', 'user.credentials_updated')->firstOrFail();

    expect($log->user_id)->toBe($superadmin->id)
        ->and($log->target_id)->toBe($owner->id)
        ->and($log->metadata['password_changed'])->toBeTrue();
});

test('role changes are audited automatically', function () {
    $user = User::factory()->create(['role' => 'merchant']);
    $user->role = 'owner';
    $user->save();

    $log = AuditLog::where('action', 'user.role_changed')->firstOrFail();

    expect($log->target_id)->toBe($user->id)
        ->and($log->metadata['old_role'])->toBe('merchant')
        ->and($log->metadata['new_role'])->toBe('owner');
});
