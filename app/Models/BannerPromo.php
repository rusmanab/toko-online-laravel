<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BannerPromo extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'slug',
        'link_target',
        'desc',
        'is_active'

    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }

    //ambil 1 thumbnail saja (OPTIMAL)
    public function thumbnail()
    {
        return $this->morphOne(Media::class, 'model')
            ->where('collection', 'bannerpromo');
    }

    public function getImageUrlAttribute()
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail->thumb)
            : null;
    }
}
