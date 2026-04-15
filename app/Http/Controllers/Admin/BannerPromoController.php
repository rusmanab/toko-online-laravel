<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\BannerPromoDataTable;
use App\Services\BannerPromoService;
use App\Http\Requests\BannerPromoRequest;
use App\DTOs\BannerPromoDTO;
use App\Transformers\Select2Transformer;

class BannerPromoController extends Controller
{
    protected BannerPromoService $bannerPromoService;
    //
    public function __construct(BannerPromoService $bannerPromoService) {
        $this->bannerPromoService = $bannerPromoService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->bannerPromoService->getListData($request);
            return BannerPromoDataTable::handle($query);
        }
        return view('cms.bannerpromo.index');
    }

    public function add(Request $request)
    {
        return view('cms.bannerpromo.add');
    }
    public function edit(int $id)
    {
        $banner = $this->bannerPromoService->findById($id);
        $data['banner'] = $banner;

        return view('cms.bannerpromo.edit',$data);
    }
    public function save(BannerPromoRequest $request)
    {
       
        $dto = BannerPromoDTO::fromRequest($request);
        $banner = $this->bannerPromoService->create($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'BannerPromo berhasil ditambahkan',
            'data' => $banner
        ]);
    }

    public function update(BannerPromoRequest $request)
    {
        $dto = BannerPromoDTO::fromRequest($request);
        $banner = $this->bannerPromoService->update($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'BannerPromo berhasil diperbaharui',
            'data' => $banner
        ]);
    }

    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $banner = $this->bannerPromoService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'BannerPromo berhasil dihapus',
            'data' => $banner
        ]);
    }
}
