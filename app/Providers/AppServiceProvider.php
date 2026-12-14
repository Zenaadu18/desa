<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Menu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(!app()->isProduction());
    View::composer('*', function ($view) {
        // Kita ambil menu utama dan semua keturunannya secara rekursif
        $menus = Menu::whereNull('parent_id')
            ->with([
                'children' => function($query) {
                    $query->where('is_active', true)->orderBy('order');
                },
                'children.children' => function($query) {
                    $query->where('is_active', true)->orderBy('order');
                },
                'children.children.children' => function($query) {
                    $query->where('is_active', true)->orderBy('order');
                }
            ])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $view->with('public_menus', $menus);
    });
}
}
