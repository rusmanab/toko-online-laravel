<?php
namespace App\DataTables;

use Yajra\DataTables\Facades\DataTables;

class BannerPromoDataTable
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
                ->editColumn('title', function($data) {
                   
                    $edit = route('bannerpromo.edit',['id' => $data->id]);

                    $raw = '<div class="d-flex">';
                    $raw.= '<a href="'.$edit.'" class="symbol symbol-50px">';
                    $raw.= '<span class="symbol-label" style="background-image:url('.$data->image_url.');"></span>';
                    $raw.= '</a>';
                    $raw.= '<div class="ms-5">';
                    $raw.= '<a href="'.$edit.'" class="text-gray-800 text-hover-primary fs-5 fw-bold mb-1" data-kt-ecommerce-category-filter="brand_name">'.$data->title.'</a>';
                    $raw.= '<div class="text-muted fs-7 fw-bold">'.$data->desc.'</div>';
                    $raw.= '</div>';
                    $raw.= '</div>';


                    return $raw;
                })
                ->addColumn('action', function($data) {
                    $edit = route('bannerpromo.edit',['id' => $data->id]);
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
                ->editColumn('is_active', function($data) {
                    $raw = '<div class="badge badge-danger">Inactive</div>';
                    if ($data->is_active == 1){
                        $raw = '<div class="badge badge-primary">Active</div>';
                    }

                    return $raw;
                })
                ->rawColumns(['action', 'id','title','is_active'])
                ->make(true);
    }
}