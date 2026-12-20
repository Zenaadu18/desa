<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Menu publik ditangani terpusat dengan cache di AppServiceProvider::boot()
    }
}
