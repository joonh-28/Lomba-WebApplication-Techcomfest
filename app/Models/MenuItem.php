<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'merchant_id',
        'name',
        'description',
        'category',
        'price',
        'image',
        'image_original',
        'image_crop_zoom',
        'image_crop_x',
        'image_crop_y',
        'is_available',
        'is_bestseller',
        'order_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'is_bestseller' => 'boolean',
        'image_crop_zoom' => 'integer',
        'image_crop_x' => 'float',
        'image_crop_y' => 'float',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function incrementOrderCount()
    {
        $this->increment('order_count');
    }
}
