<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        // Category dropdown in the header. Guarded because toko_online_test has no categories table.
        View::composer('partials.header', function ($view) {
            $view->with('categories', Schema::hasTable('categories')
                ? DB::table('categories')->pluck('name')
                : collect());

            // Badge on the cart icon: total quantity of the logged-in user's cart rows.
            $view->with('cartCount', Auth::check()
                ? (int) DB::table('cart')->where('user_id', Auth::id())->sum('quantity')
                : 0);
        });

        // Heart state on product cards: product ids in the logged-in user's wishlist, loaded once per request.
        View::composer('partials.product-card', function ($view) {
            static $wishlisted = null;
            $wishlisted ??= Auth::check()
                ? DB::table('wishlist')->where('user_id', Auth::id())->pluck('product_id')->flip()->all()
                : [];

            $view->with('wishlisted', $wishlisted);
        });
    }
}
