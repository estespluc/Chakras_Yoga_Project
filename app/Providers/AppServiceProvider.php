<?php

namespace App\Providers;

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
        //Para que las traducciones se busquen en la carpeta LANG (para JavaScript)
        $this->loadTranslationsFrom(base_path('lang'), 'custom');
    }
}
