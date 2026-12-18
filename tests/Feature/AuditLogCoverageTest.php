<?php

use App\Models\AuditLog;
use App\Models\Banner;
use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('banner create, update, toggle and delete are audited', function () {
    Storage::fake('uploads');
    $superadmin = User::factory()->create(['role' => 'superadmin']);

    $this->actingAs($superadmin)->post(route('superadmin.banners.store'), [
        'title' => 'Launch',
        'subtitle' => 'Promo',
        'sort_order' => 1,
        'image' => UploadedFile::fake()->createWithContent(
            'banner.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
        ),
    ])->assertRedirect(route('superadmin.banners.index'));

    $banner = Banner::firstOrFail();

    Storage::disk('uploads')->assertExists($banner->image);
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(Storage::disk('uploads')->url($banner->image), false);

    $created = AuditLog::where('action', 'banner.created')->where('target_id', $banner->id)->firstOrFail();
    expect($created->user_id)->toBe($superadmin->id)
        ->and($created->target_type)->toBe(Banner::class)
        ->and($created->metadata['title'])->toBe('Launch');

    $this->actingAs($superadmin)->put(route('superadmin.banners.update', $banner->id), [
        'title' => 'Updated Launch',
        'subtitle' => 'Promo',
        'sort_order' => 2,
    ])->assertRedirect(route('superadmin.banners.index'));

    $updated = AuditLog::where('action', 'banner.updated')->where('target_id', $banner->id)->latest('id')->firstOrFail();
    expect($updated->metadata['changes']['title'])->toBe('Updated Launch');

    $this->actingAs($superadmin)->patch(route('superadmin.banners.toggle', $banner->id))
        ->assertRedirect();

    $toggled = AuditLog::where('action', 'banner.status_toggled')->where('target_id', $banner->id)->firstOrFail();
    expect($toggled->metadata['changes']['is_active'])->toBeTrue();

    $this->actingAs($superadmin)->delete(route('superadmin.banners.destroy', $banner->id))
        ->assertRedirect(route('superadmin.banners.index'));

    $deleted = AuditLog::where('action', 'banner.deleted')->where('target_id', $banner->id)->firstOrFail();
    expect($deleted->metadata['title'])->toBe('Updated Launch');
});

test('food court creation audits the food court and owner account', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin']);

    $this->actingAs($superadmin)->post(route('superadmin.foodcourts.store'), [
        'name' => 'New Court',
        'location' => 'Surabaya',
        'total_tables' => 10,
        'is_active' => '1',
        'owner_name' => 'Owner Name',
        'owner_email' => 'owner.new@example.com',
        'owner_password' => 'password123',
    ])->assertRedirect(route('superadmin.foodcourts.index'));

    $foodcourt = Foodcourt::where('name', 'New Court')->firstOrFail();
    $owner = User::where('email', 'owner.new@example.com')->firstOrFail();

    $courtLog = AuditLog::where('action', 'foodcourt.created')->where('target_id', $foodcourt->id)->firstOrFail();
    expect($courtLog->user_id)->toBe($superadmin->id)
        ->and($courtLog->target_type)->toBe(Foodcourt::class)
        ->and($courtLog->metadata['name'])->toBe('New Court');

    $userLog = AuditLog::where('action', 'user.created')
        ->where('target_type', User::class)
        ->where('target_id', $owner->id)
        ->firstOrFail();
    expect($userLog->user_id)->toBe($superadmin->id)
        ->and($userLog->metadata['email'])->toBe('owner.new@example.com')
        ->and($userLog->metadata['role'])->toBe('owner')
        ->and($userLog->metadata['foodcourt_id'])->toBe($foodcourt->id);
});

test('merchant creation audits the merchant and manager account', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $owner = User::factory()->create([
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
    ]);

    $this->actingAs($owner)->post(route('owner.merchants.store'), [
        'name' => 'Gerai Baru',
        'description' => 'Enak',
        'is_active' => '1',
        'user_name' => 'Manager Baru',
        'user_email' => 'manager.new@example.com',
        'user_password' => 'password123',
    ])->assertRedirect(route('owner.merchants.index'));

    $merchant = Merchant::where('name', 'Gerai Baru')->firstOrFail();
    $manager = User::where('email', 'manager.new@example.com')->firstOrFail();

    $merchantLog = AuditLog::where('action', 'merchant.created')->where('target_id', $merchant->id)->firstOrFail();
    expect($merchantLog->user_id)->toBe($owner->id)
        ->and($merchantLog->target_type)->toBe(Merchant::class)
        ->and($merchantLog->metadata['name'])->toBe('Gerai Baru');

    $userLog = AuditLog::where('action', 'user.created')->where('target_id', $manager->id)->firstOrFail();
    expect($userLog->user_id)->toBe($owner->id)
        ->and($userLog->metadata['role'])->toBe('merchant')
        ->and($userLog->metadata['merchant_id'])->toBe($merchant->id)
        ->and($userLog->metadata['foodcourt_id'])->toBe($foodcourt->id);
});

test('food court and merchant toggles are audited', function () {
    $foodcourt = Foodcourt::create([
        'name' => 'FlavorLand',
        'location' => 'Jakarta',
        'is_active' => true,
    ]);
    $superadmin = User::factory()->create(['role' => 'superadmin']);

    $this->actingAs($superadmin)
        ->patch(route('superadmin.foodcourts.toggle', $foodcourt->id))
        ->assertRedirect();

    $foodcourtLog = AuditLog::where('action', 'foodcourt.status_toggled')
        ->where('target_id', $foodcourt->id)
        ->firstOrFail();
    expect($foodcourtLog->metadata['changes']['is_active'])->toBeFalse();

    $owner = User::factory()->create([
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
    ]);
    $merchant = Merchant::create([
        'foodcourt_id' => $foodcourt->id,
        'name' => 'Gerai',
        'is_active' => true,
    ]);

    $this->actingAs($owner)
        ->patch(route('owner.merchants.toggle', $merchant->id))
        ->assertRedirect();

    $merchantLog = AuditLog::where('action', 'merchant.status_toggled')
        ->where('target_id', $merchant->id)
        ->firstOrFail();
    expect($merchantLog->metadata['changes']['is_active'])->toBeFalse();
});

test('food court and merchant data updates are audited', function () {
    $foodcourt = Foodcourt::create(['name' => 'Old Court', 'location' => 'Old City']);
    $owner = User::factory()->create([
        'name' => 'Owner',
        'email' => 'owner@example.com',
        'role' => 'owner',
        'foodcourt_id' => $foodcourt->id,
    ]);
    $superadmin = User::factory()->create(['role' => 'superadmin']);

    $this->actingAs($superadmin)->put(route('superadmin.foodcourts.update', $foodcourt->id), [
        'form_context' => 'edit',
        'name' => 'New Court',
        'location' => 'New City',
        'open_time' => '08:00',
        'close_time' => '20:00',
        'total_tables' => 10,
        'is_active' => '1',
        'owner_name' => $owner->name,
        'owner_email' => $owner->email,
        'owner_password' => '',
    ])->assertRedirect(route('superadmin.foodcourts.index'));

    $courtLog = AuditLog::where('action', 'foodcourt.updated')
        ->where('target_id', $foodcourt->id)
        ->latest('id')
        ->firstOrFail();
    expect($courtLog->metadata['changes']['name'])->toBe('New Court')
        ->and($courtLog->metadata['changes']['location'])->toBe('New City');

    $merchant = Merchant::create([
        'foodcourt_id' => $foodcourt->id,
        'name' => 'Old Stall',
    ]);
    $manager = User::factory()->create([
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
        'foodcourt_id' => $foodcourt->id,
    ]);

    $this->actingAs($manager)->put(route('merchant.account.info.update'), [
        'merchant_name' => 'New Stall',
        'location' => 'Lantai 2',
        'open_time' => '09:00',
        'close_time' => '21:00',
    ])->assertRedirect();

    $merchantLog = AuditLog::where('action', 'merchant.updated')
        ->where('target_id', $merchant->id)
        ->latest('id')
        ->firstOrFail();
    expect($merchantLog->metadata['changes']['name'])->toBe('New Stall')
        ->and($merchantLog->metadata['changes']['location'])->toBe('Lantai 2');
});
