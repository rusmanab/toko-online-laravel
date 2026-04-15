<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Product\ProductInterface;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Category\CategoryInterface;
use App\Repositories\Category\CategoryRepository;
use App\Repositories\Brand\BrandInterface;
use App\Repositories\Brand\BrandRepository;
use App\Repositories\ProductFeatured\ProductFeaturedInterface;
use App\Repositories\ProductFeatured\ProductFeaturedRepository;
use App\Repositories\Coupon\CouponInterface;
use App\Repositories\Coupon\CouponRepository;
use App\Repositories\Slider\SliderInterface;
use App\Repositories\Slider\SliderRepository;
use App\Repositories\SliderCategory\SliderCategoryInterface;
use App\Repositories\SliderCategory\SliderCategoryRepository;
use App\Repositories\BannerPromo\BannerPromoInterface;
use App\Repositories\BannerPromo\BannerPromoRepository;
use App\Repositories\BannerPromoCategory\BannerPromoCategoryInterface;
use App\Repositories\BannerPromoCategory\BannerPromoCategoryRepository;


class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            ProductInterface::class,
            ProductRepository::class
        );
        $this->app->bind(
            CategoryInterface::class,
            CategoryRepository::class
        );
        $this->app->bind(
            BrandInterface::class,
            BrandRepository::class
        );
        $this->app->bind(
            ProductFeaturedInterface::class,
            ProductFeaturedRepository::class
        );

        $this->app->bind(
            CouponInterface::class,
            CouponRepository::class
        );

        $this->app->bind(
            SliderInterface::class,
            SliderRepository::class
        );

        $this->app->bind(
            SliderCategoryInterface::class,
            SliderCategoryRepository::class
        );
        $this->app->bind(
            BannerPromoInterface::class,
            BannerPromoRepository::class
        );
        $this->app->bind(
            BannerPromoCategoryInterface::class,
            BannerPromoCategoryRepository::class
        );
    }
}