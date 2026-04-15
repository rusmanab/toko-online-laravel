<?php

namespace App\Repositories\ProductFeatured;

use App\Models\ProductFeatured;
use Illuminate\Http\Request;
use DB;

class ProductFeaturedRepository implements ProductFeaturedInterface
{
    public function getListData(Request $request)
    {
        return DB::table('product_featureds')
                    ->join('products', 'product_featureds.product_id', '=', 'products.id')
                    ->select(
                        'product_featureds.id',
                        'products.product_name',
                        'products.price',
                        'products.image_thumb',
                    );
    }

    public function findById(int $id)
    {
        return ProductFeatured::findOrFail($id);
    }

    public function create(array $data)
    {
        return ProductFeatured::insert($data);
    }

    public function delete(int $id)
    {
        $product = ProductFeatured::findOrFail($id);

        $product->delete();
        return true;
    }
}