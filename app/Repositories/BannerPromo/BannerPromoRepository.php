<?php

namespace App\Repositories\BannerPromo;

use App\Models\BannerPromo;
use Illuminate\Http\Request;
use DB;

class BannerPromoRepository implements BannerPromoInterface
{
    public function getListData(Request $request)
    {
        return BannerPromo::Query()->select("id","title","is_active")->with('thumbnail');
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
        return BannerPromo::findOrFail($id);
    }

    public function create(array $data)
    {
        return BannerPromo::create($data);
    }

    public function update(int $id, array $data)
    {
        $coupon = BannerPromo::findOrFail($id);
        $coupon->update($data);
        return $coupon;
    }

    public function delete(int $id)
    {
        $coupon = BannerPromo::findOrFail($id);
        $coupon->delete();
        return $coupon;
    }
}