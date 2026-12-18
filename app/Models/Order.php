<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'foodcourt_id',
        'customer_name',
        'table_number',
        'phone_number',
        'total_amount',
        'payment_status',
        'order_status',
        'paid_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (filled($order->order_number)) {
                return;
            }

            do {
                $order->order_number = 'ORD-'.now()->format('ymd').'-'.strtoupper(Str::random(10));
            } while (static::where('order_number', $order->order_number)->exists());
        });
    }

    public function foodcourt()
    {
        return $this->belongsTo(Foodcourt::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Derive the order status from its items: completed when every item is done,
     * otherwise the least progressed active item status.
     */
    public function syncOrderStatus(): void
    {
        DB::transaction(function () {
            $order = static::query()->whereKey($this->getKey())->lockForUpdate()->first();

            if (! $order || $order->order_status === 'cancelled') {
                return;
            }

            $statuses = $order->orderItems()->pluck('status');

            if ($statuses->isEmpty()) {
                return;
            }

            $progress = ['pending' => 0, 'accepted' => 1, 'processing' => 2, 'completed' => 3];

            $orderStatus = $statuses->sortBy(fn (string $status) => $progress[$status] ?? 0)->first();

            $order->update(['order_status' => $orderStatus]);
            $this->forceFill(['order_status' => $orderStatus])->syncOriginalAttribute('order_status');
        });
    }

    public function getGroupedItemsByMerchantAttribute()
    {
        return $this->orderItems->groupBy('merchant_id');
    }
}
