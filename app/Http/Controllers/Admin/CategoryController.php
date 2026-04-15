<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\CategorisDataTable;
use App\Services\CategoryService;
use App\Http\Requests\CategoryRequest;
use App\DTOs\CategoryDTO;
use App\Transformers\Select2Transformer;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;
    //
    public function __construct(CategoryService $categoryService) {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->categoryService->getListData($request,1);
            return CategorisDataTable::handle($query);
        }
        return view('cms.category.index');
    }

    public function add(Request $request)
    {
        return view('cms.category.add');
    }
    public function edit(int $id)
    {
        $category = $this->categoryService->findById($id);
        $data['category'] = $category;

        return view('cms.category.edit',$data);
    }

    public function select2(Request $request)
    {
        $data = $this->categoryService->getSelect2($request->q);

        return response()->json([
            'results' => Select2Transformer::transform($data),
            'hasmore' => $data->hasMorePages()
        ]);
    }
    
    public function save(CategoryRequest $request)
    {
        
        $dto = CategoryDTO::fromRequest($request,1);
        $category = $this->categoryService->create($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Category berhasil ditambahkan',
            'data' => $category
        ]);
    }

    public function update(CategoryRequest $request)
    {
        $dto = CategoryDTO::fromRequest($request);
        $category = $this->categoryService->update($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Category berhasil diperbaharui',
            'data' => $category
        ]);
    }

    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $category = $this->categoryService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Category berhasil dihapus',
            'data' => $category
        ]);
    }
}
