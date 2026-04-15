<?php
namespace App\Services;

use App\Repositories\Coupon\CouponInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\DTOs\CouponDTO;

class CouponService
{
     protected $couponRepo;

     public function __construct(CouponInterface $repo) {
        $this->couponRepo = $repo;
     }

     public function getListData(Request $request)
     {
        return $this->couponRepo->getListData($request);
     }
     
     public function findById(int $id)
     {
         $coupon = $this->couponRepo->findById($id);

         if (!$coupon) {
            throw new NotFoundHttpException("Coupon dengan ID {$id} tidak ditemukan");
         }

         $defaultImage = asset('template/metronic/assets/media/svg/files/blank-image.svg');

         $url = $defaultImage;

         if (!empty($coupon->image) && Storage::disk('public')->exists($coupon->image)) {
            $url = asset('storage/' . $coupon->image);
         }

         $coupon->image_url = $url; 

         return $coupon;
     }

     public function create(CouponDTO $dto,Request $request)
     {
         
         $data = $dto->toArray();
         if ($request->hasFile('imageCoupon')) {
            $path = $request->file('imageCoupon')->store('coupons', 'public');

            $data['image'] = $path;
         }

        return $this->couponRepo->create($data);

     }

     public function update(CouponDTO $dto,Request $request)
     {
         $id = (int)$request->id;
         $coupon = $this->couponRepo->findById($id);
         if (!$coupon) {
            throw new NotFoundHttpException("Coupon dengan ID {$id} tidak ditemukan");
         }
         $data = $dto->toArray();

         $data['image'] = $coupon->image;
         // upload image
         if ($request->hasFile('imageCoupon')) {
            $path = $request->file('imageCoupon')->store('coupons', 'public');

            $data['image'] = $path;
         }

        return $this->couponRepo->update($id,$data);

     }

     public function delete(int $id)
     {
         $coupon = $this->couponRepo->findById($id);
         if (!$coupon) {
            throw new NotFoundHttpException("Coupon dengan ID {$id} tidak ditemukan");
         }
         return $this->couponRepo->delete($id);
     }
     public function getSelect2($search)
     {
         return $this->couponRepo->getSelect2($search);   
     }
}