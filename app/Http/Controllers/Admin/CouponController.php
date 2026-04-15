<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\CouponDataTable;
use App\Services\CouponService;
use App\Http\Requests\CouponRequest;
use App\DTOs\CouponDTO;

class CouponController extends Controller
{
    protected CouponService $couponService;
    //
    public function __construct(CouponService $couponService) {
        $this->couponService = $couponService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->couponService->getListData($request);
            return CouponDataTable::handle($query);
        }
        return view('cms.coupon.index');
    }

    public function add(Request $request)
    {
        return view('cms.coupon.add');
    }
    public function edit(int $id)
    {
        $coupon = $this->couponService->findById($id);
        $data['coupon'] = $coupon;

        return view('cms.coupon.edit',$data);
    }
    public function update(CouponRequest $request)
    {
        $dto = CouponDTO::fromRequest($request);
        $coupon = $this->couponService->update($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Coupon berhasil diperbaharui',
            'data' => $coupon
        ]);
    }

    public function save(CouponRequest $request)
    {
        $dto = CouponDTO::fromRequest($request);
        $coupon = $this->couponService->create($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $coupon
        ]);
    }
    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $coupon = $this->couponService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Coupon berhasil dihapus',
            'data' => $coupon
        ]);
    }
}
