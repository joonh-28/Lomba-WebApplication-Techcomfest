<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('image_original')->nullable()->after('image');
            $table->unsignedSmallInteger('image_crop_zoom')->nullable()->after('image_original');
            $table->decimal('image_crop_x', 5, 2)->nullable()->after('image_crop_zoom');
            $table->decimal('image_crop_y', 5, 2)->nullable()->after('image_crop_x');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('image_original')->nullable()->after('image');
            $table->unsignedSmallInteger('image_crop_zoom')->nullable()->after('image_original');
            $table->decimal('image_crop_x', 5, 2)->nullable()->after('image_crop_zoom');
            $table->decimal('image_crop_y', 5, 2)->nullable()->after('image_crop_x');
        });

        Schema::table('foodcourts', function (Blueprint $table) {
            $table->string('banner_image_original')->nullable()->after('banner_image');
            $table->unsignedSmallInteger('banner_image_crop_zoom')->nullable()->after('banner_image_original');
            $table->decimal('banner_image_crop_x', 5, 2)->nullable()->after('banner_image_crop_zoom');
            $table->decimal('banner_image_crop_y', 5, 2)->nullable()->after('banner_image_crop_x');
        });

        Schema::table('merchants', function (Blueprint $table) {
            $table->string('logo_original')->nullable()->after('logo');
            $table->unsignedSmallInteger('logo_crop_zoom')->nullable()->after('logo_original');
            $table->decimal('logo_crop_x', 5, 2)->nullable()->after('logo_crop_zoom');
            $table->decimal('logo_crop_y', 5, 2)->nullable()->after('logo_crop_x');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['image_original', 'image_crop_zoom', 'image_crop_x', 'image_crop_y']);
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['image_original', 'image_crop_zoom', 'image_crop_x', 'image_crop_y']);
        });

        Schema::table('foodcourts', function (Blueprint $table) {
            $table->dropColumn(['banner_image_original', 'banner_image_crop_zoom', 'banner_image_crop_x', 'banner_image_crop_y']);
        });

        Schema::table('merchants', function (Blueprint $table) {
            $table->dropColumn(['logo_original', 'logo_crop_zoom', 'logo_crop_x', 'logo_crop_y']);
        });
    }
};
