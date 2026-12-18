<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditEvents;
use Illuminate\Database\Eloquent\Model;

class Foodcourt extends Model
{
    use RecordsAuditEvents;

    protected $fillable = [
        'name',
        'location',
        'address',
        'banner_image',
        'banner_image_original',
        'banner_image_crop_zoom',
        'banner_image_crop_x',
        'banner_image_crop_y',
        'description',
        'open_time',
        'close_time',
        'total_tables',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_tables' => 'integer',
        'banner_image_crop_zoom' => 'integer',
        'banner_image_crop_x' => 'float',
        'banner_image_crop_y' => 'float',
    ];

    public function merchants()
    {
        return $this->hasMany(Merchant::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function owners()
    {
        return $this->hasMany(User::class)->where('role', 'owner');
    }
}
