<?php

namespace App\Providers;
use Illuminate\Support\Facades\Blade; 
use App\Http\Livewire\AppWebLayout;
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

    
    public function boot(): void
    {
        Blade::component('app-web-layout', AppWebLayout::class);
    }
}
