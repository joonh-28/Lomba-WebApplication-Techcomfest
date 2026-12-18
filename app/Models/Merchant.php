<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditEvents;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use RecordsAuditEvents;

    protected $fillable = [
        'foodcourt_id',
        'name',
        'description',
        'logo',
        'logo_original',
        'logo_crop_zoom',
        'logo_crop_x',
        'logo_crop_y',
        'logo_position',
        'logo_zoom',
        'logo_offset',
        'is_active',
        'location',
        'booth_number',
        'address',
        'open_time',
        'close_time',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'logo_crop_zoom' => 'integer',
        'logo_crop_x' => 'float',
        'logo_crop_y' => 'float',
        'open_time' => 'datetime:H:i',
        'close_time' => 'datetime:H:i',
    ];

    public function foodcourt()
    {
        return $this->belongsTo(Foodcourt::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function getTodayRevenueAttribute()
    {
        return $this->orderItems()
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today())
                    ->where('payment_status', 'paid');
            })
            ->sum('subtotal');
    }

    public function getTodayOrdersCountAttribute()
    {
        return $this->orderItems()
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today());
            })
            ->distinct('order_id')
            ->count('order_id');
    }
}
