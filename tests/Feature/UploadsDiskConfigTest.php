<?php

use App\Providers\AppServiceProvider;

test('s3 uploads disk passes validation when credentials are present', function () {
    config(['filesystems.disks.uploads' => [
        'driver' => 's3',
        'bucket' => 'bucket',
        'key' => 'key',
        'secret' => 'secret',
    ]]);

    expect(fn () => AppServiceProvider::ensureUploadsDiskIsConfigured())
        ->not->toThrow(RuntimeException::class);
});

test('s3 uploads disk fails loudly when credentials are missing', function () {
    config(['filesystems.disks.uploads' => [
        'driver' => 's3',
        'bucket' => null,
        'key' => null,
        'secret' => null,
    ]]);

    AppServiceProvider::ensureUploadsDiskIsConfigured();
})->throws(RuntimeException::class, 'AWS_BUCKET, AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY');
