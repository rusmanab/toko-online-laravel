<?php

namespace App\Repositories\ProductFeatured;
use Illuminate\Http\Request;

interface ProductFeaturedInterface
{
    public function getListData(Request $request);
    public function findById(int $id);
    public function create(array $data);
    public function delete(int $id);
}