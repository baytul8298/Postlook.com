<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CraftPillar extends Model
{
    protected $fillable = [
        'title', 'description', 'icon', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
