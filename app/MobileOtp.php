<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MobileOtp extends Model
{
    protected $table = 'mobile_otp';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'phone',
        'otp_code',
        'type',
        'is_used',
        'expires_at',
        'created_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'otp_code' => 'integer',
        'is_used' => 'boolean',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->created_at)) {
                $model->created_at = now();
            }
        });
    }
}
