<?php

namespace App\Providers;


// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

use Illuminate\Validation\Rules\Password;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Personalizamos los requisitos de contraseña para toda la app
        //Password::defaults(function () {
        //    return Password::min(8)
        //    ->mixedCase()      // Mayúsculas y minúsculas
        //    ->letters()        // Requiere letras
        //    ->numbers()        // Requiere al menos un número
        //    ->symbols()        // Requiere al menos un símbolo como @, #, $, etc.
        //    ->uncompromised(); // Rechaza contraseñas filtradas en leaks públicos
        //});
    }
}
