<?php

use App\Models\Banner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function fakeBannerImage(): UploadedFile
{
    return UploadedFile::fake()->createWithContent(
        'banner.png',
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
    );
}

test('banner stores link and button options and exposes them on the landing page', function () {
    Storage::fake('uploads');
    $superadmin = User::factory()->create(['role' => 'superadmin']);

    $this->actingAs($superadmin)->post(route('superadmin.banners.store'), [
        'title' => '',
        'subtitle' => '',
        'link_url' => 'https://example.com/promo',
        'is_active' => '1',
        'image' => fakeBannerImage(),
    ])->assertRedirect(route('superadmin.banners.index'));

    $banner = Banner::firstOrFail();

    expect($banner->link_url)->toBe('https://example.com/promo')
        ->and($banner->show_button)->toBeFalse();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('https:\/\/example.com\/promo', false)
        ->assertSee('"showButton":false', false);
});

test('banner rejects unsafe link schemes', function () {
    Storage::fake('uploads');
    $superadmin = User::factory()->create(['role' => 'superadmin']);

    $this->actingAs($superadmin)->post(route('superadmin.banners.store'), [
        'link_url' => 'javascript:alert(1)',
        'image' => fakeBannerImage(),
    ])->assertSessionHasErrors('link_url');
});
