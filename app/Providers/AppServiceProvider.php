<?php

namespace App\Providers;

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
    public function boot()
    {
        // Sidebar Categories
        View::composer('partials.sidebar', function ($view) {
            $view->with('categories', [
                (object) ['name' => 'Electronics'],
                (object) ['name' => 'Books'],
                (object) ['name' => 'Clothes'],
            ]);
        });

        // Users Page
        View::composer('pages.users.index', function ($view) {
            $view->with('users', [
                ['name' => 'Ahmed Ali', 'email' => 'ahmed@example.com', 'active' => true],
                ['name' => 'Sara Mohamed', 'email' => 'sara@example.com', 'active' => false],
            ]);
        });
    }
}
