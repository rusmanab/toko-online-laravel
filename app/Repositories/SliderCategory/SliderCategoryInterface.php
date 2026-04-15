<?php

namespace App\Repositories\SliderCategory;
use Illuminate\Http\Request;

interface SliderCategoryInterface
{
    public function getListData(Request $request);
    public function createBulk(array $data);
    public function delete(int $id);
}