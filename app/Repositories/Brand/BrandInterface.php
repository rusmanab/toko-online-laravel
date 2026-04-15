<?php

namespace App\Repositories\Brand;
use Illuminate\Http\Request;

interface BrandInterface
{
    public function getListData(Request $request);
    public function getSelect2($search);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}