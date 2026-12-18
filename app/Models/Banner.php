<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditEvents;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use RecordsAuditEvents;

    protected $fillable = [
        'image',
        'image_original',
        'image_crop_zoom',
        'image_crop_x',
        'image_crop_y',
        'title',
        'subtitle',
        'link_url',
        'show_button',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_button' => 'boolean',
        'sort_order' => 'integer',
        'image_crop_zoom' => 'integer',
        'image_crop_x' => 'float',
        'image_crop_y' => 'float',
    ];
}
