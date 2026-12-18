<?php

namespace App\Providers;

use App\Models\Alumno;
use App\Observers\AlumnoObserver;
use App\Services\QrService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registrar servicios en el contenedor.
     */
    public function register(): void
    {
        // Registrar QrService como singleton (una sola instancia en toda la app)
        $this->app->singleton(QrService::class, function ($app) {
            return new QrService();
        });
    }

    /**
     * Bootstrap de servicios.
     */
    public function boot(): void
    {
        // Registrar el Observer del Alumno
        // Esto genera QRs automáticamente al crear cualquier alumno
        Alumno::observe(AlumnoObserver::class);
    }
}
