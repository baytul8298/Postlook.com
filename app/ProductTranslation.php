<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductTranslation extends Model
{
    protected $fillable = ['product_id', 'name', 'subtitle', 'short_description', 'lang'];

    public function product(){
      return $this->belongsTo(Product::class);
    }
}
