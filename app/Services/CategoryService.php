<?php
namespace App\Services;

use App\Repositories\Category\CategoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\CategoryDTO;
use Illuminate\Support\Facades\DB;

class CategoryService
{
     protected CategoryInterface $categoryRepo;
      
     protected UploadService $uploadService;

     public function __construct(CategoryInterface $repo, UploadService $uploadService) {
        $this->categoryRepo = $repo;
        $this->uploadService = $uploadService;
     }

     public function getListData(Request $request,int $type)
     {
        return $this->categoryRepo->getListData($request,$type);
     }
     
     public function findById(int $id)
     {
         $category = $this->categoryRepo->findById($id);

         if (!$category) {
            throw new NotFoundHttpException("Category dengan ID {$id} tidak ditemukan");
         }

         $defaultImage = asset('template/metronic/assets/media/svg/files/blank-image.svg');

         $url = $defaultImage;

         if (!empty($category->image) && Storage::disk('public')->exists($category->image)) {
            $url = asset('storage/' . $category->image);
         }

         $category->image_url = $url; 

         return $category;
     }

     public function create(CategoryDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         try {
            DB::beginTransaction();
            $data = $dto->toArray();
            $category = $this->categoryRepo->create($data);
            if ($request->hasFile('imageCategory')) {

                  $uploads = $this->uploadService->upload(
                     $request->file('imageCategory'),
                     'categories'
                  );

                  foreach ($uploads as $img) {
                     $uploadedFiles[] = $img; // simpan buat rollback file

                     $category->media()->create([
                        'collection' => 'categories',
                        'original' => $img['original'],
                        'thumb'    => $img['thumb'],
                        'mobile'   => $img['mobile'],
                     ]);
                  }
            }

            DB::commit();

            return $category;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }
         

     }

     public function update(CategoryDTO $dto,Request $request)
     {
         $uploadedFiles = [];
         $uploadedFilesOld = [];
         try {
            $id = (int)$request->id;
            $category = $this->categoryRepo->findById($id);
            DB::beginTransaction();

            $data = $dto->toArray();
            $updatecategory = $this->categoryRepo->update($id,$data);
            
            if ($request->hasFile('imageCategory')) {
               
               $uploadedFilesOld = $category->media()
                  ->get(['original', 'thumb', 'mobile'])
                  ->toArray();

               $category->media()->delete();

               $uploads = $this->uploadService->upload(
                  $request->file('imageCategory'),
                  'categories'
               );

               foreach ($uploads as $img) {
                  $uploadedFiles[] = $img; // simpan buat rollback file

                  $category->media()->create([
                     'collection' => 'categories',
                     'original' => $img['original'],
                     'thumb'    => $img['thumb'],
                     'mobile'   => $img['mobile'],
                  ]);
               }
               
            }
            
            DB::commit();
            $this->uploadService->delete($uploadedFilesOld);
            return $updatecategory;

         } catch (\Throwable $e) {

            DB::rollBack();
            // hapus file yang sudah keupload
            $this->uploadService->delete($uploadedFiles);
            throw $e;
         }

         $id = (int)$request->id;
         $category = $this->categoryRepo->findById($id);
         
         $data = $dto->toArray();

         $data['image'] = $category->image;
         $data['image_big'] = $category->image_big;
         $data['image_mobile'] = $category->image_mobile;
         // upload image
         if ($request->hasFile('imageCategory')) {
            $path = $request->file('imageCategory')->store('categories', 'public');

            $data['image'] = $path;
            $data['image_big'] = $path;
            $data['image_mobile'] = $path;
         }

        return $this->categoryRepo->update($id,$data);

     }
     
     public function getSelect2($search)
     {
         return $this->categoryRepo->getSelect2($search);   
     }
     public function delete(int $id)
     {
         $category = $this->categoryRepo->findById($id);
         
         return $this->categoryRepo->delete($id);
     }
     
}