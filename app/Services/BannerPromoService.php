<?php
namespace App\Services;

use App\Repositories\BannerPromo\BannerPromoInterface;
use App\Repositories\BannerPromoCategory\BannerPromoCategoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\BannerPromoDTO;
use Illuminate\Support\Facades\DB;

class BannerPromoService
{
     protected BannerPromoInterface $sliderRepo;
     protected BannerPromoCategoryInterface $sliderCategoryRepo;
     protected UploadService $uploadService;

     public function __construct(BannerPromoInterface $repo,UploadService $uploadService,BannerPromoCategoryInterface $sliderCategoryRepo) {
        $this->sliderRepo = $repo;
        $this->uploadService = $uploadService;
        $this->sliderCategoryRepo = $sliderCategoryRepo;
     }

     public function getListData(Request $request)
     {
        return $this->sliderRepo->getListData($request);
     }
     
     public function findById(int $id)
     {
         $slider = $this->sliderRepo->findById($id);

         if (!$slider) {
            throw new NotFoundHttpException("BannerPromo dengan ID {$id} tidak ditemukan");
         }

         $defaultImage = asset('template/metronic/assets/media/svg/files/blank-image.svg');

         $url = $defaultImage;

         if (!empty($slider->image) && Storage::disk('public')->exists($slider->image)) {
            $url = asset('storage/' . $slider->image);
         }

         $slider->image_url = $url; 

         return $slider;
     }

     public function create(BannerPromoDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         try {
            DB::beginTransaction();
            
            $imageBannerPromo = $this->sliderRepo->create($dto->toArray());
            $sliderId   = $imageBannerPromo->id;

            $categoryIdArrays = $request->category_id;
            $now = now();
            $data = array_map(function ($categoryId) use ($sliderId,$now) {
               return [
                        'banner_promo_id' => $sliderId,
                        'category_id' => $categoryId,
                        'created_at' => $now,
                        'updated_at' => $now,
                     ];
            }, $categoryIdArrays);
         
            $this->sliderCategoryRepo->createBulk($data);
            if ($request->hasFile('imageBannerPromo')) {

                  $uploads = $this->uploadService->upload(
                     $request->file('imageBannerPromo'),
                     'bannerpromo'
                  );

                  foreach ($uploads as $img) {
                     $uploadedFiles[] = $img; // simpan buat rollback file

                     $imageBannerPromo->media()->create([
                        'collection' => 'bannerpromo',
                        'original' => $img['original'],
                        'thumb'    => $img['thumb'],
                        'mobile'   => $img['mobile'],
                     ]);
                  }
            }

            DB::commit();

            return $imageBannerPromo;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }


     }

     public function update(BannerPromoDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         $uploadedFilesOld = [];
         try {
            $id = (int)$request->id;
            $slider = $this->sliderRepo->findById($id);
            DB::beginTransaction();

            $data = $dto->toArray();
            $updateBannerPromo = $this->sliderRepo->update($id,$data);
            
            if ($request->hasFile('imageBannerPromo')) {
               
               $uploadedFilesOld = $updateBannerPromo->media()
                  ->get(['original', 'thumb', 'mobile'])
                  ->toArray();

               $slider->media()->delete();

               $uploads = $this->uploadService->upload(
                  $request->file('imageBannerPromo'),
                  'sliders'
               );

               foreach ($uploads as $img) {
                  $uploadedFiles[] = $img; // simpan buat rollback file

                  $slider->media()->create([
                     'collection' => 'sliders',
                     'original' => $img['original'],
                     'thumb'    => $img['thumb'],
                     'mobile'   => $img['mobile'],
                  ]);
               }
               
            }
            
            DB::commit();
            $this->uploadService->delete($uploadedFilesOld);
            return $updateBannerPromo;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }

         $id = (int)$request->id;
         $slider = $this->sliderRepo->findById($id);
         if (!$slider) {
            throw new NotFoundHttpException("BannerPromo dengan ID {$id} tidak ditemukan");
         }
         $data = $dto->toArray();

         $data['image'] = $slider->image;
         // upload image
         if ($request->hasFile('imageBannerPromo')) {
            $path = $request->file('imageBannerPromo')->store('coupons', 'public');

            $data['image'] = $path;
         }

        return $this->sliderRepo->update($id,$data);

     }

     public function delete(int $id)
     {
         $slider = $this->sliderRepo->findById($id);
         
         return $this->sliderRepo->delete($id);
     }
     public function getSelect2($search)
     {
         return $this->sliderRepo->getSelect2($search);   
     }
}