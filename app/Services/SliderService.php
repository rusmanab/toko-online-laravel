<?php
namespace App\Services;

use App\Repositories\Slider\SliderInterface;
use App\Repositories\SliderCategory\SliderCategoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\SliderDTO;
use Illuminate\Support\Facades\DB;

class SliderService
{
     protected SliderInterface $sliderRepo;
     protected SliderCategoryInterface $sliderCategoryRepo;
     protected UploadService $uploadService;

     public function __construct(SliderInterface $repo,UploadService $uploadService,SliderCategoryInterface $sliderCategoryRepo) {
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
            throw new NotFoundHttpException("Slider dengan ID {$id} tidak ditemukan");
         }

         $defaultImage = asset('template/metronic/assets/media/svg/files/blank-image.svg');

         $url = $defaultImage;

         if (!empty($slider->image) && Storage::disk('public')->exists($slider->image)) {
            $url = asset('storage/' . $slider->image);
         }

         $slider->image_url = $url; 

         return $slider;
     }

     public function create(SliderDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         try {
            DB::beginTransaction();
            
            $imageSlider = $this->sliderRepo->create($dto->toArray());
            $sliderId   = $imageSlider->id;

            $categoryIdArrays = $request->category_id;
            $now = now();
            $data = array_map(function ($categoryId) use ($sliderId,$now) {
               return [
                        'slider_id' => $sliderId,
                        'category_id' => $categoryId,
                        'created_at' => $now,
                        'updated_at' => $now,
                     ];
            }, $categoryIdArrays);
         
            $this->sliderCategoryRepo->createBulk($data);
            if ($request->hasFile('imageSlider')) {

                  $uploads = $this->uploadService->upload(
                     $request->file('imageSlider'),
                     'sliders'
                  );

                  foreach ($uploads as $img) {
                     $uploadedFiles[] = $img; // simpan buat rollback file

                     $imageSlider->media()->create([
                        'collection' => 'sliders',
                        'original' => $img['original'],
                        'thumb'    => $img['thumb'],
                        'mobile'   => $img['mobile'],
                     ]);
                  }
            }

            DB::commit();

            return $imageSlider;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }


     }

     public function update(SliderDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         $uploadedFilesOld = [];
         try {
            $id = (int)$request->id;
            $slider = $this->sliderRepo->findById($id);
            DB::beginTransaction();

            $data = $dto->toArray();
            $updateSlider = $this->sliderRepo->update($id,$data);
            
            if ($request->hasFile('imageSlider')) {
               
               $uploadedFilesOld = $updateSlider->media()
                  ->get(['original', 'thumb', 'mobile'])
                  ->toArray();

               $slider->media()->delete();

               $uploads = $this->uploadService->upload(
                  $request->file('imageSlider'),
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
            return $updateSlider;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }

         $id = (int)$request->id;
         $slider = $this->sliderRepo->findById($id);
         if (!$slider) {
            throw new NotFoundHttpException("Slider dengan ID {$id} tidak ditemukan");
         }
         $data = $dto->toArray();

         $data['image'] = $slider->image;
         // upload image
         if ($request->hasFile('imageSlider')) {
            $path = $request->file('imageSlider')->store('coupons', 'public');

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