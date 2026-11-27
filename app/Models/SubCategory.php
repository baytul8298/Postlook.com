<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
class SubCategory extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name','parent_id','level','slug','banner','icon','featured','top','digital','meta_title','meta_description'];
    protected static function booted(){static::addGlobalScope('subcategory',fn(Builder $q)=>$q->where('level',1));}
    public function category(){return $this->belongsTo(Category::class,'parent_id');}
    public function subSubCategories(){return $this->hasMany(SubSubCategory::class,'parent_id');}
}
