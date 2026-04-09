<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ProductCategory;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Share product categories with all views
        View::composer('*', function ($view) {
            $categories = ProductCategory::orderBy('category_name')->get();
            $view->with('categories', $categories);
        });
    }
}
