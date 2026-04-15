<?php
namespace App\DataTables;

use Yajra\DataTables\Facades\DataTables;

class CouponDataTable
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
                ->editColumn('is_active', function($data) {
                    $raw = '<div class="badge badge-danger">Inactive</div>';
                    if ($data->is_active == 1){
                        $raw = '<div class="badge badge-primary">Active</div>';
                    }

                    return $raw;
                })
                ->addColumn('action', function($data) {
                    $edit = route('brand.edit',['id' => $data->id]);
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
                ->rawColumns(['action', 'id','is_active'])
                ->make(true);
    }
}