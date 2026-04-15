<?php

namespace App\Repositories\Slider;
use Illuminate\Http\Request;

interface SliderInterface
{
    public function getListData(Request $request);
    public function getSelect2($search);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}