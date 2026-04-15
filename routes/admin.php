<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController as Home;
use App\Http\Controllers\Admin\ProductController as Product;
use App\Http\Controllers\Admin\CategoryController as Category;
use App\Http\Controllers\Admin\BrandController as Brand;
use App\Http\Controllers\Admin\ProductFeaturedController as ProductFeatured;
use App\Http\Controllers\Admin\CouponController as Coupon;
use App\Http\Controllers\Admin\SliderController as Slider;
use App\Http\Controllers\Admin\BannerPromoController as BannerPromo;

Route::get('/', [Home::class, 'index'])->name('home');
Route::get('/logout', [Home::class, 'logout'])->name('logout');

Route::controller(Product::class)->group(function () {
    Route::get('product', 'index')->name('product');
    Route::get('product/add', 'add')->name('product.add');
    Route::get('product/select2', 'select2')->name('product.select2');
    Route::get('product/edit/{id}', 'edit')->name('product.edit');
    Route::post('product/save','save')->name('product.save');
    Route::post('product/delete', 'delete')->name('product.delete');
});

Route::controller(Category::class)->group(function () {
    Route::get('category', 'index')->name('category');
    Route::get('category/select2', 'select2')->name('category.select2');
    Route::get('category/add', 'add')->name('category.add');
    Route::get('category/edit/{id}', 'edit')->name('category.edit');
    Route::post('category/save','save')->name('category.save');
    Route::post('category/update','update')->name('category.update');
    Route::post('category/delete', 'delete')->name('category.delete');
});

Route::controller(Brand::class)->group(function () {
    Route::get('brand', 'index')->name('brand');
    Route::get('brand/add', 'add')->name('brand.add');
    Route::get('brand/edit/{id}', 'edit')->name('brand.edit');
    Route::get('brand/select2', 'select2')->name('brand.select2');
    Route::post('brand/save','save')->name('brand.save');
    Route::post('brand/update','update')->name('brand.update');
    Route::post('brand/delete', 'delete')->name('brand.delete');
});

Route::controller(ProductFeatured::class)->group(function () {
    Route::get('productfeatured', 'index')->name('productfeatured');
    Route::get('productfeatured/add', 'add')->name('productfeatured.add');
    Route::post('productfeatured/save','save')->name('productfeatured.save');
    Route::post('productfeatured/delete', 'delete')->name('productfeatured.delete');
});

Route::controller(Coupon::class)->group(function () {
    Route::get('coupon', 'index')->name('coupon');
    Route::get('coupon/add', 'add')->name('coupon.add');
    Route::get('coupon/edit/{id}', 'edit')->name('coupon.edit');
    Route::get('coupon/select2', 'select2')->name('coupon.select2');
    Route::post('coupon/save','save')->name('coupon.save');
    Route::post('coupon/update/{id}','update')->name('coupon.update');
    Route::post('coupon/delete', 'delete')->name('coupon.delete');
});

Route::controller(Slider::class)->group(function () {
    Route::get('slider', 'index')->name('slider');
    Route::get('slider/add', 'add')->name('slider.add');
    Route::get('slider/edit/{id}', 'edit')->name('slider.edit');
    Route::get('slider/select2', 'select2')->name('slider.select2');
    Route::post('slider/save','save')->name('slider.save');
    Route::post('slider/update/{id}','update')->name('slider.update');
    Route::post('slider/delete', 'delete')->name('slider.delete');
});

Route::controller(BannerPromo::class)->group(function () {
    Route::get('bannerpromo', 'index')->name('bannerpromo');
    Route::get('bannerpromo/add', 'add')->name('bannerpromo.add');
    Route::get('bannerpromo/edit/{id}', 'edit')->name('bannerpromo.edit');
    Route::get('bannerpromo/select2', 'select2')->name('bannerpromo.select2');
    Route::post('bannerpromo/save','save')->name('bannerpromo.save');
    Route::post('bannerpromo/update/{id}','update')->name('bannerpromo.update');
    Route::post('bannerpromo/delete', 'delete')->name('bannerpromo.delete');
});