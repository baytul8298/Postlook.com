<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'eyebrow_text', 'title', 'subtitle', 'badge_text', 'photo',
        'published', 'sort_order', 'link', 'cta_primary_text', 'cta_primary_url',
        'cta_secondary_text', 'cta_secondary_url', 'featured_product_id'
    ];

    public function featuredProduct()
    {
        return $this->belongsTo(Product::class, 'featured_product_id');
    }
}
