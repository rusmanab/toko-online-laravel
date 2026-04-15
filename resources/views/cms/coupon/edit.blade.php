@extends('layouts.cms.main')
@section("title")
Edit Coupon
@endsection
@section('page_class', 'coupon-form')
@section("content")

<div id="kt_app_toolbar" class="app-toolbar pt-7 pt-lg-10">
  <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex align-items-stretch">
    <!--begin::Toolbar wrapper-->
    <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
      <!--begin::Page title-->
      <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
        <!--begin::Title-->
        <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Category</h1>
        <!--end::Title-->
        <!--begin::Breadcrumb-->
        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
          <!--begin::Item-->
          <li class="breadcrumb-item text-muted"><a href="route('home')">Dasbor</a></li>
          <li class="breadcrumb-item">
            <span class="bullet bg-gray-500 w-5px h-2px"></span>
          </li>
          <li class="breadcrumb-item text-muted"><a href="{{route('brand' )}}">List of Brand</a></li>
          <li class="breadcrumb-item">
            <span class="bullet bg-gray-500 w-5px h-2px"></span>
          </li>
          <li class="breadcrumb-item muted" >Edit</li>
          <!--end::Item-->
        </ul>
        <!--end::Breadcrumb-->
      </div>
      <!--end::Page title-->
      <!--begin::Actions-->
      <div class="d-flex align-items-center gap-2 gap-lg-3">
        
      </div>
      <!--end::Actions-->
    </div>
    <!--end::Toolbar wrapper-->
  </div>
  <!--end::Toolbar container-->
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container container-fluid">
        <!--begin::Form-->
        <form method="post" class="form " id="formAdd" action="{{ route('coupon.update', $coupon->id) }}">
            <!--begin::Aside column-->
            @csrf
            <input type="hidden" name="id" id="id" value="{{ $coupon->id }}" />
            <div class="card card-flush py-4">
                <div class="card-header">
                    <div class="card-title">
                        <h2>Coupon Information</h2>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">Coupon Name</label>
                        <div class="col-md-8">
                            <input type="text" name="coupon_name" class="form-control" placeholder="Coupon name" required value="{{ $coupon->coupon_name }}"/>
                        </div>
                    </div>

                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">Coupon Code</label>
                        <div class="col-md-8">
                            <input type="text" name="code" class="form-control" placeholder="Coupon code" required value="{{ $coupon->code }}"/>
                        </div>
                    </div>

                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label">Free Shipping</label>
                        <div class="col-md-8">
                            <select name="shipping" class="form-select">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>

                    <!-- Coupon Type -->
                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">Coupon Type</label>
                        <div class="col-md-8">
                            <select name="coupon_type" class="form-select">
                                <option value="1">Percentage</option>
                                <option value="2">Fixed Amount</option>
                            </select>
                        </div>
                    </div>

                    <!-- Value -->
                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">Value</label>
                        <div class="col-md-8">
                            <input type="number" name="value" class="form-control" placeholder="Enter value" required value="{{ $coupon->value }}"/>
                        </div>
                    </div>

                    <!-- Start Date -->
                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">Start Date</label>
                        <div class="col-md-8">
                            <input type="date" name="start_date" class="form-control" required value="{{ $coupon->start_date }}"/>
                        </div>
                    </div>

                    <!-- End Date -->
                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">End Date</label>
                        <div class="col-md-8">
                            <input type="date" name="end_date" class="form-control" required value="{{ $coupon->end_date }}"/>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="row mb-6 fv-row">
                        <label class="col-md-4 col-form-label required">Status</label>
                        <div class="col-md-8">
                            <select name="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer py-0">
                    <div class="d-flex justify-content-end">
                        <a href="{{route('brand')}}" class="btn btn-light me-5">Cancel</a>

                        <button type="submit" id="btnSimpan" class="btn btn-primary">
                            <span class="indicator-label">Save Changes</span>
                            <span class="indicator-progress">
                                Please wait...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <!--end::Form-->
    </div>
    <!--end::Content container-->
</div>

@endsection