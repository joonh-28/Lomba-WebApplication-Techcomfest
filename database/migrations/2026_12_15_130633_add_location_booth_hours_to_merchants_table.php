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
        Schema::table('merchants', function (Blueprint $table) {
            $table->string('location')->nullable()->after('description');
            $table->string('booth_number')->nullable()->after('location');
            $table->text('address')->nullable()->after('booth_number');
            $table->time('open_time')->nullable()->after('address');
            $table->time('close_time')->nullable()->after('open_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropColumn(['location', 'booth_number', 'address', 'open_time', 'close_time']);
        });
    }
};