<?php

namespace App\Repositories\Coupon;

use App\Models\Coupon;
use Illuminate\Http\Request;
use DB;

class CouponRepository implements CouponInterface
{
    public function getListData(Request $request)
    {
        return Coupon::Query()->select("id","coupon_name","code","start_date","end_date","is_active");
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
        return Coupon::findOrFail($id);
    }

    public function create(array $data)
    {
        return Coupon::create($data);
    }

    public function update(int $id, array $data)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update($data);
        return $coupon;
    }

    public function delete(int $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delte();
        return $coupon;
    }
}