<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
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
        view()->composer('layouts.language-switcher', function ($view) {
            $view->with('current_locale', app()->getLocale());
            $view->with('available_locales', config('app.available_locales'));
        });

        session()->put('locale', 'da');
        session()->put('float', 'right');
        session()->put('dir', 'rtl');
        app()->setLocale(session()->get('locale'));
        
        $settings = Setting::find(1);
        View::share('settings', $settings);
        Schema::defaultStringLength(191);
    }
}
