@extends('layouts.cms.main')
@section("title")
List Product
@endsection 
@section('page_class', 'product-index')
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
          <li class="breadcrumb-item muted" >Daftar Produk</li>
         
        </ul>
      </div>
      <div class="d-flex align-items-center gap-2 gap-lg-3">
        
      </div>
    </div>
  </div>
</div>
<div id="kt_app_content" class="app-content flex-column-fluid">
  <div id="kt_app_content_container" class="app-container container-fluid">
    <div class="card">
      <div class="card-header border-0 pt-6">
        <div class="card-title">
            Daftar Produk
        </div>
        <div class="card-toolbar">
          <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
            
            <a href="" class="btn btn-primary btn-icon-text mb-2 mb-md-0">Tambah Produk</a>

          </div>
          
        </div>
      </div>
      <div class="card-body py-4">
        <table id="tableList" class="table align-middle table-row-dashed fs-6 gy-5" style="width: 100%" 
        data-routelist = "{{ route('product') }}"
        data-routedelete = "{{ route('product.delete') }}";
        data-title=""> 
          <thead>
              <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                  <th>No</th>
                  <th>Image</th>
                  <th>Product Name</th>
                  <th>Price</th>
                  <th>Status</th>
                  <th>Action</th>
              </tr>
          </thead>
          <tbody class="text-gray-600 fw-semibold">
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection