<?php

namespace App\Providers;

use App\Models\Usuario;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('panel-vendedor', fn (Usuario $usuario): bool => $usuario->tieneRolActivo('vendedor'));
        Gate::define('panel-mecanico', fn (Usuario $usuario): bool => $usuario->tieneRolActivo('mecanico'));
    }
}
