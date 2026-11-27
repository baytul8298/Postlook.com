<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
  protected $fillable = [
    'product_id', 'user_id', 'rating', 'comment', 'reviewer_title', 'status', 'is_featured', 'viewed'
  ];

  protected $casts = [
    'is_featured' => 'boolean',
  ];

  public function user(){
    return $this->belongsTo(User::class);
  }

  public function product(){
    return $this->belongsTo(Product::class);
  }
}
