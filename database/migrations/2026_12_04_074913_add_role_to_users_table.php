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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['superadmin', 'owner', 'merchant'])->default('merchant')->after('email');
            $table->foreignId('merchant_id')->nullable()->constrained('merchants')->onDelete('cascade')->after('role');
            $table->foreignId('foodcourt_id')->nullable()->constrained('foodcourts')->onDelete('cascade')->after('merchant_id');
            $table->boolean('is_active')->default(true)->after('foodcourt_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['merchant_id']);
            $table->dropForeign(['foodcourt_id']);
            $table->dropColumn(['role', 'merchant_id', 'foodcourt_id', 'is_active']);
        });
    }
};
