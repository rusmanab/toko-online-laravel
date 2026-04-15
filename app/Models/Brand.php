<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'brand_name',
        'brand_desc',
        'slug',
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
            ->where('collection', 'brand');
    }

    public function getImageUrlAttribute()
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail->thumb)
            : null;
    }
    
}
