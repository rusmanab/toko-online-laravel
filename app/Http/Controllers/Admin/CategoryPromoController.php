<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\CategoryPromoDataTable;
use App\Services\CategoryPromoService;
use App\Http\Requests\CategoryPromoRequest;
use App\DTOs\CategoryPromoDTO;
use App\Transformers\Select2Transformer;

class CategoryPromoController extends Controller
{
    protected CategoryPromoService $bannerPromoService;
    //
    public function __construct(CategoryPromoService $bannerPromoService) {
        $this->bannerPromoService = $bannerPromoService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->bannerPromoService->getListData($request);
            return CategoryPromoDataTable::handle($query);
        }
        return view('cms.bannerpromo.index');
    }

    public function add(Request $request)
    {
        return view('cms.bannerpromo.add');
    }
    public function edit(int $id)
    {
        $slider = $this->bannerPromoService->findById($id);
        $data['slider'] = $slider;

        return view('cms.bannerpromo.edit',$data);
    }
    public function save(CategoryPromoRequest $request)
    {
       
        $dto = CategoryPromoDTO::fromRequest($request);
        $slider = $this->bannerPromoService->create($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'CategoryPromo berhasil ditambahkan',
            'data' => $slider
        ]);
    }

    public function update(CategoryPromoRequest $request)
    {
        $dto = CategoryPromoDTO::fromRequest($request);
        $slider = $this->bannerPromoService->update($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'CategoryPromo berhasil diperbaharui',
            'data' => $slider
        ]);
    }

    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $slider = $this->bannerPromoService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'CategoryPromo berhasil dihapus',
            'data' => $slider
        ]);
    }
}
