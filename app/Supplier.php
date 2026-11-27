<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'name', 'type', 'country_code', 'region', 'certification', 'website'
    ];

    public function traceabilityRecords()
    {
        return $this->hasMany(ProductTraceability::class, 'supplier_id');
    }
}
