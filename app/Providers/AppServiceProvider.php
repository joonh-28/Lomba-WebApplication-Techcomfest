<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        self::ensureUploadsDiskIsConfigured();
    }

    public static function ensureUploadsDiskIsConfigured(): void
    {
        $disk = config('filesystems.disks.uploads');

        if (($disk['driver'] ?? null) !== 's3') {
            return;
        }

        $missing = array_keys(array_filter([
            'AWS_BUCKET' => $disk['bucket'] ?? null,
            'AWS_ACCESS_KEY_ID' => $disk['key'] ?? null,
            'AWS_SECRET_ACCESS_KEY' => $disk['secret'] ?? null,
        ], fn ($value) => blank($value)));

        if ($missing !== []) {
            throw new RuntimeException(
                'UPLOADS_DISK=s3 tetapi konfigurasi S3 belum lengkap: '.implode(', ', $missing).'.'
                .' Set env tersebut, atau ubah UPLOADS_DISK=local.'
            );
        }
    }
}
