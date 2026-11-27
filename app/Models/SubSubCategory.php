<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
class SubSubCategory extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name','parent_id','level','slug','banner','icon','featured','top','digital','meta_title','meta_description'];
    protected static function booted(){static::addGlobalScope('subsubcategory',fn(Builder $q)=>$q->where('level',2));}
    public function subCategory(){return $this->belongsTo(SubCategory::class,'parent_id');}
}
