<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $progress = ['pending' => 0, 'accepted' => 1, 'processing' => 2, 'completed' => 3];

        DB::table('orders')->orderBy('id')->chunkById(200, function ($orders) use ($progress) {
            foreach ($orders as $order) {
                $statuses = DB::table('order_items')->where('order_id', $order->id)->pluck('status');

                if ($statuses->isEmpty()) {
                    continue;
                }

                $status = $statuses->sortBy(fn (string $itemStatus) => $progress[$itemStatus] ?? 0)->first();

                if ($status !== $order->order_status) {
                    DB::table('orders')->where('id', $order->id)->update(['order_status' => $status]);
                }
            }
        });
    }

    public function down(): void
    {
        // Data correction only; previous stale values are not restored.
    }
};
