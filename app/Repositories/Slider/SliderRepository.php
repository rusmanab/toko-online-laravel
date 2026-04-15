<?php

namespace App\Repositories\Slider;

use App\Models\Slider;
use Illuminate\Http\Request;
use DB;

class SliderRepository implements SliderInterface
{
    public function getListData(Request $request)
    {
        return Slider::Query()->select("id","title","is_active")->with('thumbnail');
    }

    public function getSelect2($search = null)
    {
        return DB::table('coupons')
            ->select("id","coupon_name as name")
            ->when($search, function ($q) use ($search) {
                $q->where('coupon_name', 'like', "%{$search}%");
            })
            ->orderBy('coupon_name')
            ->paginate(10);
    }
    public function findById(int $id)
    {
        return Slider::findOrFail($id);
    }

    public function create(array $data)
    {
        return Slider::create($data);
    }

    public function update(int $id, array $data)
    {
        $coupon = Slider::findOrFail($id);
        $coupon->update($data);
        return $coupon;
    }

    public function delete(int $id)
    {
        $coupon = Slider::findOrFail($id);
        $coupon->delete();
        return $coupon;
    }
}