<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Slider;
use App\Models\BannerPromo;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::morphMap([
            'brand' => Brand::class,
            'category' => Category::class,
            'slider' => Slider::class,
            'bannerpromo' => BannerPromo::class,
        ]);
    }
    
}
