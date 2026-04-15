<?php

namespace App\Repositories\Product;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductRepository implements ProductInterface
{
    public function getListData(Request $request)
    {
        return Product::Query()->select("id","price","description","product_name","status","slug");
    }
    public function getSelect2($search = null)
    {
        return Product::Query()
            ->select("id","product_name as name")
            ->when($search, function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%");
            })
            ->orderBy('product_name')
            ->paginate(10);
    }
    public function findById(int $id)
    {
        return Product::findOrFail($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(int $id, array $data)
    {
        $product = Product::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function delete(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return $product;
        //return Product::destroy($id);
    }
}