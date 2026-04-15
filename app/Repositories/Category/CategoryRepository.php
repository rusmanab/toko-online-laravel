<?php

namespace App\Repositories\Category;

use App\Models\Category;
use Illuminate\Http\Request;
use DB;

class CategoryRepository implements CategoryInterface
{
    public function getListData(Request $request, int $type=0)
    {
        return Category::Query()->where("category_type", $type)->select("id","category_name","category_desc","slug")->with('thumbnail');
    }
    public function getSelect2($search = null)
    {
        return DB::table('categories')
            ->select("id","category_name as name")
            ->when($search, function ($q) use ($search) {
                $q->where('category_name', 'like', "%{$search}%");
            })
            ->orderBy('category_name')
            ->paginate(10);
    }

    public function findById(int $id)
    {
        return Category::findOrFail($id);
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update(int $id, array $data)
    {
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function delete(int $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return $category;
    }
}