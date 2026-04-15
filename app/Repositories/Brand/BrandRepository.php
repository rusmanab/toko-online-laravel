<?php

namespace App\Repositories\Brand;

use App\Models\Brand;
use Illuminate\Http\Request;
use DB;

class BrandRepository implements BrandInterface
{
    public function getListData(Request $request)
    {
        return Brand::Query()->select("id","brand_name","brand_desc","slug")->with('thumbnail');
    }

    public function getSelect2($search = null)
    {
        return DB::table('brands')
            ->select("id","brand_name as name")
            ->when($search, function ($q) use ($search) {
                $q->where('brand_name', 'like', "%{$search}%");
            })
            ->orderBy('brand_name')
            ->paginate(10);
    }
    public function findById(int $id)
    {
        $brand = Brand::with(['media' => function ($q) {
            $q->where('collection', 'brand');
        }])->findOrFail($id);
        
        return $brand;
    }

    public function create(array $data)
    {
        return Brand::create($data);
    }

    public function update(int $id, array $data)
    {
        $brand = Brand::findOrFail($id);
        $brand->update($data);
        return $brand;
    }

    public function delete(int $id)
    {
        $brand = Brand::findOrFail($id);
        
        $brand->delete();
        return $brand;
    }
}