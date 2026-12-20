<?php

namespace App\Providers;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Model::preventLazyLoading(!app()->isProduction());

        View::composer(['partials.navbar', 'partials.hero-header'], function ($view) {
            $menus = Cache::rememberForever('public_menus_tree', function () {
                return Menu::whereNull('parent_id')
                    ->with([
                        'children' => function ($query) {
                            $query->where('is_active', true)->orderBy('order');
                        },
                        'children.children' => function ($query) {
                            $query->where('is_active', true)->orderBy('order');
                        },
                        'children.children.children' => function ($query) {
                            $query->where('is_active', true)->orderBy('order');
                        },
                    ])
                    ->where('is_active', true)
                    ->orderBy('order')
                    ->get();
            });

            $view->with('public_menus', $menus);
        });
    }
}
