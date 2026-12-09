<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductSizeMeasurement extends Model
{
    protected $fillable = [
        'product_id',
        'size_label',
        'measurements_in',
        'measurements_cm',
        'sort_order',
    ];

    protected $casts = [
        'measurements_in' => 'array',
        'measurements_cm' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Convert an inch value (or numeric string) to centimeters.
     */
    public static function toCm($val): string
    {
        $val = trim((string) $val);
        if ($val === '' || !is_numeric($val)) {
            return $val;
        }
        $cm = round(((float) $val) * 2.54, 2);
        return rtrim(rtrim(number_format($cm, 2, '.', ''), '0'), '.');
    }

    /**
     * Convert a centimeter value (or numeric string) to inches.
     */
    public static function toIn($val): string
    {
        $val = trim((string) $val);
        if ($val === '' || !is_numeric($val)) {
            return $val;
        }
        $in = round(((float) $val) / 2.54, 2);
        return rtrim(rtrim(number_format($in, 2, '.', ''), '0'), '.');
    }
}
