@extends('layouts.cms.main')
@section("title")
List Of Coupon
@endsection 
@section('page_class', 'coupon-index')
@section("content")
<div id="kt_app_toolbar" class="app-toolbar pt-7 pt-lg-10">
  <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex align-items-stretch">
    <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
       <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
        <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0"></h1>
       
        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
          
          <li class="breadcrumb-item text-muted"><a href="{{route('home')}}">Dasbor</a></li>
          <li class="breadcrumb-item">
            <span class="bullet bg-gray-500 w-5px h-2px"></span>
          </li>
          <li class="breadcrumb-item muted" >List of Coupon</li>
        </ul>
      </div>
      <div class="d-flex align-items-center gap-2 gap-lg-3">
        
      </div>
    </div>
  </div>
</div>
<div id="kt_app_content" class="app-content flex-column-fluid">
<!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container container-fluid">
      <!--begin::Category-->
      <div class="card card-flush">
        <!--begin::Card header-->
        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
          <!--begin::Card title-->
          <div class="card-title">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative my-1">
              <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
              <input type="text" data-kt-ecommerce-category-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Category" />
            </div>
            <!--end::Search-->
          </div>
          <!--end::Card title-->
          <!--begin::Card toolbar-->
          <div class="card-toolbar">
            <!--begin::Add customer-->
            <a href="{{ route('coupon.add') }}" class="btn btn-primary">Add Coupon</a>
            <!--end::Add customer-->
          </div>
          <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body pt-0">
          <div id="kt_ecommerce_products_table_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
            <div class="table-responsive">

              <!--begin::Table-->
              <table class="table align-middle table-row-dashed fs-6 gy-5" id="tableList"
                data-routelist = "{{ route('coupon') }}"
                data-routedelete = "{{ route('coupon.delete') }}";
              >
                <thead>
                  <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                    <th class="w-20px pe-2">
                      <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                        <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_ecommerce_category_table .form-check-input" value="1" />
                      </div>
                    </th>
                    <th class="min-w-150px">Coupon Name</th>
                    <th class="min-w-100px">Coupon Code</th>
                    <th class="min-w-50px">From Date</th>
                    <th class="min-w-50px">To Date</th>
                    <th class="min-w-100px">Status</th>
                    <th class="text-end min-w-50px">Actions</th>
                  </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                  
                </tbody>
                <!--end::Table body-->
              </table>
              <!--end::Table-->
            </div>
          </div>
        </div>
        <!--end::Card body-->
      </div>
      <!--end::Category-->
    </div>
    <!--end::Content container-->
</div>

@endsection