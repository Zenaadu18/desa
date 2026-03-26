<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Menu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function boot(): void
{
    View::composer('*', function ($view) {
        // Kita ambil menu utama dan semua keturunannya secara rekursif
        $menus = Menu::whereNull('parent_id')
            ->with(['allChildren' => function($query) {
                $query->where('is_active', true)->orderBy('order');
            }])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $view->with('public_menus', $menus);
    });
}
}
