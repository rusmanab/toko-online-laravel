<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\SliderDataTable;
use App\Services\SliderService;
use App\Http\Requests\SliderRequest;
use App\DTOs\SliderDTO;
use App\Transformers\Select2Transformer;

class SliderController extends Controller
{
    protected SliderService $sliderService;
    //
    public function __construct(SliderService $sliderService) {
        $this->sliderService = $sliderService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->sliderService->getListData($request);
            return SliderDataTable::handle($query);
        }
        return view('cms.slider.index');
    }

    public function add(Request $request)
    {
        return view('cms.slider.add');
    }
    public function edit(int $id)
    {
        $slider = $this->sliderService->findById($id);
        $data['slider'] = $slider;

        return view('cms.slider.edit',$data);
    }
    public function save(SliderRequest $request)
    {
       
        $dto = SliderDTO::fromRequest($request);
        $slider = $this->sliderService->create($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Slider berhasil ditambahkan',
            'data' => $slider
        ]);
    }

    public function update(SliderRequest $request)
    {
        $dto = SliderDTO::fromRequest($request);
        $slider = $this->sliderService->update($dto,$request);

        return response()->json([
            'success' => true,
            'message' => 'Slider berhasil diperbaharui',
            'data' => $slider
        ]);
    }

    public function delete(Request $request)
    {
        $id = (int) $request->id;
     
        $slider = $this->sliderService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Slider berhasil dihapus',
            'data' => $slider
        ]);
    }
}
