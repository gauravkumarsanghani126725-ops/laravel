<?php

namespace App\Providers;

use App\Models\Product;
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
        // Automatically share live inventory counts & categories with the Sidebar Menu
        View::composer('layouts.sidebar', function ($view) {
            if (! Schema::hasTable('products')) {
                $view->with([
                    'sidebarTotalCount' => 0,
                    'sidebarLowStockCount' => 0,
                    'sidebarOutOfStockCount' => 0,
                    'sidebarCategories' => [],
                    'sidebarProducts' => collect(),
                ]);

                return;
            }

            $view->with([
                'sidebarTotalCount' => Product::count(),
                'sidebarLowStockCount' => Product::where('quantity', '>', 0)->whereColumn('quantity', '<=', 'reorder_level')->count(),
                'sidebarOutOfStockCount' => Product::where('quantity', '<=', 0)->count(),
                'sidebarCategories' => Product::select('category')->distinct()->orderBy('category')->pluck('category'),
                'sidebarProducts' => Product::select('id', 'name', 'sku', 'quantity')->orderBy('name')->get(),
            ]);
        });
    }
}
