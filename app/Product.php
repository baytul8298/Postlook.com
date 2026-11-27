<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App;

class Product extends Model
{
    protected $fillable = [
        'name', 'subtitle', 'short_description', 'added_by', 'user_id',
        'category_id', 'subcategory_id', 'subsubcategory_id', 'brand_id',
        'video_provider', 'video_link', 'unit_price', 'purchase_price',
        'unit', 'fabric_composition', 'fit_type', 'model_info', 'care_instructions',
        'size_guide_id', 'trust_badges', 'badge_text', 'is_eco_certified',
        'is_new_arrival', 'slug', 'colors', 'choice_options', 'variations', 'current_stock'
    ];

    protected $casts = [
        'trust_badges' => 'array',
        'is_eco_certified' => 'boolean',
        'is_new_arrival' => 'boolean',
    ];

    public function getTranslation($field = '', $lang = false){
      $lang = $lang == false ? App::getLocale() : $lang;
      $product_translations = $this->hasMany(ProductTranslation::class)->where('lang', $lang)->first();
      return $product_translations != null ? $product_translations->$field : $this->$field;
    }

    public function product_translations(){
    	return $this->hasMany(ProductTranslation::class);
    }

    public function category(){
    	return $this->belongsTo(Category::class);
    }

    public function brand(){
    	return $this->belongsTo(Brand::class);
    }

    public function user(){
    	return $this->belongsTo(User::class);
    }

    public function orderDetails(){
    return $this->hasMany(OrderDetail::class);
    }

    public function reviews(){
    return $this->hasMany(Review::class)->where('status', 1);
    }

    public function wishlists(){
    return $this->hasMany(Wishlist::class);
    }

    public function stocks(){
    return $this->hasMany(ProductStock::class);
    }

    public function sizeGuide(){
        return $this->belongsTo(SizeGuide::class, 'size_guide_id');
    }

    public function collections(){
        return $this->belongsToMany(Collection::class, 'collection_product', 'product_id', 'collection_id')
            ->withPivot('sort_order');
    }

    public function traceability(){
        return $this->hasMany(ProductTraceability::class, 'product_id');
    }
}
