<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteBanner extends Model
{
    protected $fillable = [
        'image',
        'position_x',
        'position_y',
        'title',
        'highlight',
        'description',
        'alt_text',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'position_x' => 'integer',
            'position_y' => 'integer',
        ];
    }
}