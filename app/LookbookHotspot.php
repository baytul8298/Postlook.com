<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LookbookHotspot extends Model
{
    protected $fillable = [
        'lookbook_id', 'product_id', 'hotspot_number', 'x_percent', 'y_percent', 'custom_label'
    ];

    public function lookbook()
    {
        return $this->belongsTo(Lookbook::class, 'lookbook_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
