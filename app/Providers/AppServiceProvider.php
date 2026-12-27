<?php

namespace App\Providers;

use App\Jenjang;
use App\Prodi;
use App\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['template.BaseView', 'template.HomeView', 'home.index'], function ($view) {
            $view->with('data', [
                'j' => Jenjang::NotIn(),
                'p' => Prodi::NotIn(),
            ]);
        });

        View::share('siteSettings', SiteSetting::values());
    }
}
