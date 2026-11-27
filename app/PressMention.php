<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PressMention extends Model
{
    protected $fillable = [
        'publication_name', 'logo', 'quote', 'article_url', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
