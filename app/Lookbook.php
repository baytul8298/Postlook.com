<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Lookbook extends Model
{
    protected $fillable = [
        'eyebrow_text', 'title', 'subtitle', 'image', 'quote_text',
        'quote_author', 'hint_text', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function hotspots()
    {
        return $this->hasMany(LookbookHotspot::class, 'lookbook_id')->orderBy('hotspot_number');
    }
}
