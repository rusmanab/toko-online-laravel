<?php
namespace App\Services;

use App\Repositories\Product\ProductInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\ProductDTO;

class ProductService
{
     protected $productRepo;

     public function __construct(ProductInterface $repo) {
        $this->productRepo = $repo;
     }

     public function getListData(Request $request)
     {
        return $this->productRepo->getListData($request);
     }
     public function getSelect2($search)
     {
         return $this->productRepo->getSelect2($search);   
     }

     public function createProduct(ProductDTO $dto,Request $request)
     {
         $data = $dto->toArray();
        
      // upload image
      if ($request->hasFile('imageProduct')) {
         $path = $request->file('imageProduct')->store('products', 'public');

         $data['image'] = $path;
         $data['image_thumb'] = $path; // sementara sama
      }

        // Simpan data via repository
        return $this->productRepo->create($data);

     }
}