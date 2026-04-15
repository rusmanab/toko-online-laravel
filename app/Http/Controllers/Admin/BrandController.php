<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\BrandDataTable;
use App\Services\BrandService;
use App\Http\Requests\BrandRequest;
use App\DTOs\BrandDTO;
use App\Transformers\Select2Transformer;

class BrandController extends Controller
{
    protected BrandService $brandService;
    //
    public function __construct(BrandService $brandService) {
        $this->brandService = $brandService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->brandService->getListData($request);
            return BrandDataTable::handle($query);
        }
        return view('cms.brand.index');
    }

    public function add(Request $request)
    {
        return view('cms.brand.add');
    }
    public function edit(int $id)
    {
        $brand = $this->brandService->findById($id);
        $data['brand'] = $brand;

        return view('cms.brand.edit',$data);
    }

    public function select2(Request $request)
    {
        $data = $this->brandService->getSelect2($request->q);

        return response()->json([
            'results' => Select2Transformer::transform($data),
            'hasmore' => $data->hasMorePages()
        ]);
    }

    public function save(BrandRequest $request)
    {
       
        $dto = BrandDTO::fromRequest($request);
        $brand = $this->brandService->create($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Brand berhasil ditambahkan',
            'data' => $brand
        ]);
    }

    public function update(BrandRequest $request)
    {
        $dto = BrandDTO::fromRequest($request);
        $brand = $this->brandService->update($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Brand berhasil diperbaharui',
            'data' => $brand
        ]);
    }

    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $brand = $this->brandService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Brand berhasil dihapus',
            'data' => $brand
        ]);
    }
}
