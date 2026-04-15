<?php
namespace App\Transformers;

class Select2Transformer extends BaseTransformer
{
    public static function transform($data)
    {
       
        return self::collection($data, function ($item) {
            return [
                'id' => (int)$item->id,
                'text' => $item->name
            ];
        });
    }
}