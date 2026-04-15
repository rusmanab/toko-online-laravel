<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'parent_id',
        'is_parent',
        'parent_position',
        'category_type',
        'category_name',
        'category_desc',
        'slug',
        'image',
        'image_big',
        'image_mobile',
        'is_delete'
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }

    //ambil 1 thumbnail saja (OPTIMAL)
    public function thumbnail()
    {
        return $this->morphOne(Media::class, 'model')
            ->where('collection', 'categories');
    }

    public function getImageUrlAttribute()
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail->thumb)
            : null;
    }
}
