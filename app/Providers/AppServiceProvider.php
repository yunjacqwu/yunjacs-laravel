<?php

namespace App\Providers;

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
        });
    }
}
