<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductTraceability extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'product_traceability';

    protected $fillable = [
        'product_id', 'supplier_id', 'stage', 'batch_code', 'carbon_kg', 'notes'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
