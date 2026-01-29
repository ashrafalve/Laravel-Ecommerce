<?php

namespace App\Providers;

use Illuminate\Support\Facades\Session;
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
        // Share cart count with all views
        view()->composer('*', function ($view) {
            $cart = Session::get('cart', []);
            $totalItems = 0;

            foreach ($cart as $item) {
                $totalItems += $item['quantity'];
            }

            $view->with('cartCount', $totalItems);
        });
    }
}
