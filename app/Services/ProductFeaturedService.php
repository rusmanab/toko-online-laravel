<?php
namespace App\Services;

use App\Repositories\ProductFeatured\ProductFeaturedInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\ProductFeaturedDTO;

class ProductFeaturedService
{
     protected $productFeaturedRepo;

     public function __construct(ProductFeaturedInterface $repo) {
        $this->productFeaturedRepo = $repo;
     }

     public function getListData(Request $request)
     {
        return $this->productFeaturedRepo->getListData($request);
     }
     
     public function findById(int $id)
     {
         $product = $this->productFeaturedRepo->findById($id);

         if (!$product) {
            throw new NotFoundHttpException("Brand dengan ID {$id} tidak ditemukan");
         }

         $defaultImage = asset('template/metronic/assets/media/svg/files/blank-image.svg');

         $url = $defaultImage;

         if (!empty($product->image) && Storage::disk('public')->exists($product->image)) {
            $url = asset('storage/' . $product->image);
         }

         $product->image_url = $url; 

         return $product;
     }

     public function create(Request $request)
     {
        
         $dtos = [];
         foreach ($request->input('product_id', []) as $product_id) {
            $dto = new ProductFeaturedDTO(product_id: $product_id);
            $dtos[] = $dto->toArray();
         }
        
        return $this->productFeaturedRepo->create($dtos);

     }

     public function delete(int $id)
     {
         $product = $this->productFeaturedRepo->findById($id);
         if (!$product) {
            throw new NotFoundHttpException("Brand dengan ID {$id} tidak ditemukan");
         }
         return $this->productFeaturedRepo->delete($id);
     }
     
}