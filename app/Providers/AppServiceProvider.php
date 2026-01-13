<?php

namespace App\Providers;

use Modules\Settings\Models\GeneralSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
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
        Paginator::useBootstrap();
        
        view()->composer('website.*', function ($view) {
            $alldata = GeneralSetting::get()->toArray();
            $settings = array_column($alldata, 'value', 'name');
            $view->with([
                'alldata' => $settings,
            ]);
        });
    }
}
