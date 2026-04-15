<?php
namespace App\Services;

use App\Repositories\Brand\BrandInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\BrandDTO;
use Illuminate\Support\Facades\DB;

class BrandService
{
     protected BrandInterface $brandRepo;
     protected UploadService $uploadService;

     public function __construct(BrandInterface $repo,  UploadService $uploadService) {
        $this->brandRepo = $repo;
        $this->uploadService = $uploadService;
     }

     public function getListData(Request $request)
     {
        return $this->brandRepo->getListData($request);
     }
     
     public function findById(int $id)
     {
         $brand = $this->brandRepo->findById($id);

         $defaultImage = asset('template/metronic/assets/media/svg/files/blank-image.svg');

         $url = $defaultImage;

         if (!empty($brand->image) && Storage::disk('public')->exists($brand->image)) {
            $url = asset('storage/' . $brand->image);
         }

         $brand->image_url = $url; 

         return $brand;
     }

     public function create(BrandDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         try {
            DB::beginTransaction();

            $brand = $this->brandRepo->create($dto->toArray());
            if ($request->hasFile('imageBrand')) {

                  $uploads = $this->uploadService->upload(
                     $request->file('imageBrand'),
                     'brands'
                  );

                  foreach ($uploads as $img) {
                     $uploadedFiles[] = $img; // simpan buat rollback file

                     $brand->media()->create([
                        'collection' => 'brand',
                        'original' => $img['original'],
                        'thumb'    => $img['thumb'],
                        'mobile'   => $img['mobile'],
                     ]);
                  }
            }

            DB::commit();

            return $brand;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }
     }

     public function update(BrandDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         $uploadedFilesOld = [];
         try {
            $id = (int)$request->id;
            $brand = $this->brandRepo->findById($id);
            DB::beginTransaction();

            $data = $dto->toArray();
            $updateBrand = $this->brandRepo->update($id,$data);
            
            if ($request->hasFile('imageBrand')) {
               
               $uploadedFilesOld = $brand->media()
                  ->get(['original', 'thumb', 'mobile'])
                  ->toArray();

               $brand->media()->delete();

               $uploads = $this->uploadService->upload(
                  $request->file('imageBrand'),
                  'brands'
               );

               foreach ($uploads as $img) {
                  $uploadedFiles[] = $img; // simpan buat rollback file

                  $brand->media()->create([
                     'collection' => 'brand',
                     'original' => $img['original'],
                     'thumb'    => $img['thumb'],
                     'mobile'   => $img['mobile'],
                  ]);
               }
               
            }
            
            DB::commit();
            $this->uploadService->delete($uploadedFilesOld);
            return $brand;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }
        
     }

     public function delete(int $id)
     {
         $brand = $this->brandRepo->findById($id);
         
         return $this->brandRepo->delete($id);
     }
     public function getSelect2($search)
     {
         return $this->brandRepo->getSelect2($search);   
     }
}