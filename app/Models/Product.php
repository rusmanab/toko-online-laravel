<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'product_name',
        'image',
        'image_thumb',
        'slug',
        'sku',
        'category_id',
        'brand_id',
        'description',
        'price',
        'qty',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'rating',
        'viewed',
        'is_delete',
        'status'
    ];
}
