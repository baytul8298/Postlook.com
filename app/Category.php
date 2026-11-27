<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App;

class Category extends Model
{
    protected $fillable = [
        'parent_id', 'level', 'name', 'tagline', 'category_sl', 'commision_rate',
        'banner', 'icon', 'featured', 'is_curated', 'top', 'digital', 'slug',
        'meta_title', 'meta_description'
    ];

    protected $casts = [
        'is_curated' => 'boolean',
    ];

    public function getTranslation($field = '', $lang = false){
        $lang = $lang == false ? App::getLocale() : $lang;
        $category_translation = $this->hasMany(CategoryTranslation::class)->where('lang', $lang)->first();
        return $category_translation != null ? $category_translation->$field : $this->$field;
    }

    public function category_translations(){
    	return $this->hasMany(CategoryTranslation::class);
    }

    public function products(){
    	return $this->hasMany(Product::class);
    }

    public function classified_products(){
    	return $this->hasMany(CustomerProduct::class);
    }


}
