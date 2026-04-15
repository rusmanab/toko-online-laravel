<?php

namespace App\Repositories\Category;
use Illuminate\Http\Request;

interface CategoryInterface
{
    public function getListData(Request $request, int $type);
    public function getSelect2($request);    
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}