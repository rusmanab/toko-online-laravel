<?php
namespace App\Transformers;

class BaseTransformer
{
    public static function collection($items, $callback)
    {
        $collection = $items instanceof \Illuminate\Pagination\AbstractPaginator
            ? $items->getCollection()
            : collect($items);

        return $collection->map($callback);
    }

    public static function item($item, $callback)
    {
        return $callback($item);
    }
}