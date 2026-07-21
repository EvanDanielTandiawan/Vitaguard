<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        // Share a default `$layout` variable, tapi JANGAN timpa kalau controller
        // sudah set $layout sendiri (lewat compact('layout') ke view()).
        View::composer('*', function ($view) {
            if (array_key_exists('layout', $view->getData())) {
                return;
            }

            $layout = 'layouts.adminlte4';
            if (Auth::check() && Auth::user()->role === 'member') {
                $layout = 'layouts.eshop';
            }
            $view->with('layout', $layout);
        });
    }
}
