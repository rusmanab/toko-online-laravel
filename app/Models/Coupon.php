<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'coupon_name',
        'code',
        'coupon_type',
        'shipping',
        'value',
        'start_date',
        'end_date',
        'is_active',
        'is_delete'
    ];
}
