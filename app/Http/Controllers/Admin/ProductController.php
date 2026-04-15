<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\ProductDataTable;
use App\Services\ProductService;
use App\Http\Requests\ProductRequest;
use App\DTOs\ProductDTO;
use App\Transformers\Select2Transformer;

class ProductController extends Controller
{
    protected ProductService $productService;
    //
    public function __construct(ProductService $productService) {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->productService->getListData($request);
            return ProductDataTable::handle($query);
        }
        return view('cms.product.index');
    }

    public function add(Request $request)
    {
        return view('cms.product.add');
    }

    public function save(ProductRequest $request)
    {
        $dto = ProductDTO::fromRequest($request);
        $product = $this->productService->createProduct($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ]);
    }

    public function select2(Request $request)
    {
        $data = $this->productService->getSelect2($request->q);

        return response()->json([
            'results' => Select2Transformer::transform($data),
            'hasmore' => $data->hasMorePages()
        ]);
    }
}
