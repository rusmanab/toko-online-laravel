<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\ProductFeaturedDataTable;
use App\Services\ProductFeaturedService;
use App\Http\Requests\ProductFeaturedRequest;
use App\DTOs\ProductFeaturedDTO;

class ProductFeaturedController extends Controller
{
    protected ProductFeaturedService $productService;
    //
    public function __construct(ProductFeaturedService $productService) {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->productService->getListData($request);
            return ProductFeaturedDataTable::handle($query);
        }
        return view('cms.featuredproduct.index');
    }

    public function add(Request $request)
    {
        return view('cms.featuredproduct.add');
    }

    public function save(ProductFeaturedRequest $request)
    {
        $product = $this->productService->create($request);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ]);
    }
    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $brand = $this->productService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Brand berhasil dihapus',
            'data' => $brand
        ]);
    }
}
