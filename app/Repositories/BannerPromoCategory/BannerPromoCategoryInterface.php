<?php

namespace App\Repositories\BannerPromoCategory;
use Illuminate\Http\Request;

interface BannerPromoCategoryInterface
{
    public function getListData(Request $request);
    public function createBulk(array $data);
    public function delete(int $id);
}