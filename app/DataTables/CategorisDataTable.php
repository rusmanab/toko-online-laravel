<?php
namespace App\DataTables;

use Yajra\DataTables\Facades\DataTables;

class CategorisDataTable
{
    public static function handle($query)
    {
        return Datatables::of($query)->addIndexColumn()
                ->editColumn('id', function ($data)  {
                    $td = '<div class="form-check form-check-sm form-check-custom form-check-solid">';
                    $td.= '<input class="form-check-input" type="checkbox" value="1" />';
                    $td.= '</div>';
                    return $td;
                })
                ->editColumn('category_name', function($data) {
                    $edit = route('product.edit',['id' => $data->id]);

                    $raw = '<div class="d-flex">';
                    $raw.= '<a href="'.$edit.'" class="symbol symbol-50px">';
                    $raw.= '<span class="symbol-label" style="background-image:url('.$data->image_url.');"></span>';
                    $raw.= '</a>';
                    $raw.= '<div class="ms-5">';
                    $raw.= '<a href="'.$edit.'" class="text-gray-800 text-hover-primary fs-5 fw-bold mb-1" data-kt-ecommerce-category-filter="category_name">'.$data->category_name.'</a>';
                    $raw.= '<div class="text-muted fs-7 fw-bold">'.$data->category_desc.'</div>';
                    $raw.= '</div>';
                    $raw.= '</div>';


                    return $raw;
                })
                ->addColumn('action', function($data) {
                    $edit = route('category.edit',['id' => $data->id]);
                    $raw = '<a href="#" class="btn btn-sm btn-light btn-active-light-primary btn-flex btn-center" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions ';
                    $raw.= '<i class="ki-outline ki-down fs-5 ms-1"></i></a>';
                    $raw.= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                    $raw.= '<div class="menu-item px-3">';
                    $raw.= '<a href="'.$edit.'" class="menu-link px-3">Edit</a>';
                    $raw.= '</div>';
                    $raw.= '<div class="menu-item px-3">';
                    $raw.= '<a href="#" data-id="'.$data->id.'" class="menu-link px-3 delete" data-kt-ecommerce-category-filter="delete_row">Delete</a>';
                    $raw.= '</div>';
                    $raw.= '</div>';

                    return $raw;
                })
                ->rawColumns(['action', 'id','category_name'])
                ->make(true);
    }
}