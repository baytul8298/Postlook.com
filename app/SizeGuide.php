<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SizeGuide extends Model
{
    protected $fillable = [
        'name', 'unit', 'columns_json', 'rows_json', 'fit_note', 'status'
    ];

    protected $casts = [
        'columns_json' => 'array',
        'rows_json' => 'array',
        'status' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'size_guide_id');
    }
}
