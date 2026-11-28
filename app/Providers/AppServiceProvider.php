<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        if (app()->isProduction()) {
            URL::forceHttps();
        }

        View::composer(['layouts.*', 'site.*', 'admin.*'], function ($view) {
            $view->with('site', Schema::hasTable('settings') ? Setting::all_() : Setting::DEFAULTS);
        });
        //
    }
}
