<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('menu_items')
            ->whereNull('category')
            ->update(['category' => 'makanan']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Backfilled rows cannot be distinguished from items originally set to "makanan".
    }
};
