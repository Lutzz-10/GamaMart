<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        View::composer(['layouts.app', 'components.navbar', 'components.footer'], function (BladeView $view): void {
            $navCategories = collect();
            $cartCount = 0;

            try {
                if (Schema::hasTable('categories')) {
                    $navCategories = Category::query()
                        ->orderBy('name')
                        ->get(['id', 'name', 'slug']);
                }

                if (Auth::check() && Schema::hasTable('carts')) {
                    $cartCount = (int) Cart::query()
                        ->where('user_id', Auth::id())
                        ->sum('quantity');
                }
            } catch (\Throwable) {
                $navCategories = collect();
                $cartCount = 0;
            }

            $view->with([
                'navCategories' => $navCategories,
                'cartCount' => $cartCount,
            ]);
        });
    }
}
