<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    //
     protected $fillable = [
        'model_type',
        'model_id',
        'collection',
        'original',
        'thumb',
        'mobile'
    ];

    public function model()
    {
        return $this->morphTo();
    }
}
