<?php
namespace App\DataTables;

use Yajra\DataTables\Facades\DataTables;

class ProductDataTable
{
    public static function handle($query)
    {
        return Datatables::of($query)->addIndexColumn()
                ->addColumn('action', function ($data)  {
                    $edit = route('product.edit',['id' => $data->id]);
                    $tbl = '<a href="'.$edit.'" ><i class="ki-solid ki-duotone ki-message-edit fs-2x"></i></a> ';
                    $tbl.= '<a href="#" data-id="'.$data->id.'" class="delete"><i class="ki-solid ki-duotone ki-message-minus fs-2x"></i></a>';
                    return $tbl;
                })
                ->editColumn('image', function($data) {
                    $url = asset('storage/' . $data->image_thumb);
                    $raw = '<div class="d-flex align-items-center">';
                    $raw .= '<a href="#" class="symbol symbol-50px">';
                    $raw .= '<span class="symbol-label" style="background-image:url(\'' . $url . '\'); background-size: cover;"></span>';
                    $raw .= '</a>';
                    $raw .= '</div>';


                    return $raw;
                })
                ->editColumn('priduct_name', function($data) {
                   

                    return $data->product_name;
                })
                ->rawColumns(['action', 'title','image'])
                ->make(true);
    }
}