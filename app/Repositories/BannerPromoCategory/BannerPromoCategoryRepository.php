<?php

namespace App\Repositories\BannerPromoCategory;

use App\Models\BannerPromoCategory;
use Illuminate\Http\Request;
use DB;

class BannerPromoCategoryRepository implements BannerPromoCategoryInterface
{
    public function getListData(Request $request)
    {
        return BannerPromoCategory::Query()->select("id","title","is_active");
    }

    public function createBulk(array $data)
    {
        return BannerPromoCategory::insert($data);
    }


    public function delete(int $id)
    {
        $slider = BannerPromoCategory::findOrFail($id);
        $slider->delte();
        return $slider;
    }
}