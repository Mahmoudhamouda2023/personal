<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // $settings = Setting::public('value', 'key')->toArray();
        $settings = Setting::pluck('value', 'key')->toArray();
        View::Share('settings', $settings);
    }
}
