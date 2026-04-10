<?php

namespace App\Providers;

use App\Models\Menu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Menyuntikkan variabel $public_menus ke file layouts.navbar
        // Pastikan path 'layouts.navbar' sesuai dengan lokasi file navbar Anda
        View::composer('layouts.navbar', function ($view) {
            $menus = Menu::whereNull('parent_id')
                ->with(['children.children.children']) // Load hingga L4
                ->orderBy('order')
                ->where('is_active', true)
                ->get();

            $view->with('public_menus', $menus);
        });
    }
}