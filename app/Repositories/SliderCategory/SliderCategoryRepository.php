<?php

namespace App\Repositories\SliderCategory;

use App\Models\SliderCategory;
use Illuminate\Http\Request;
use DB;

class SliderCategoryRepository implements SliderCategoryInterface
{
    public function getListData(Request $request)
    {
        return SliderCategory::Query()->select("id","title","is_active");
    }

    public function createBulk(array $data)
    {
        return SliderCategory::insert($data);
    }


    public function delete(int $id)
    {
        $slider = SliderCategory::findOrFail($id);
        $slider->delte();
        return $slider;
    }
}