<?php

namespace App\Providers;

use App\Interfaces\ServiceRepositoryInterface;
use App\Repositories\ServiceRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Vincula cada interfaz con su implementación concreta.
     * El contenedor de Laravel resolverá automáticamente la dependencia
     * en cualquier constructor que declare la interfaz.
     */
    public function register(): void
    {
        $this->app->bind(
            ServiceRepositoryInterface::class,
            ServiceRepository::class,
        );
    }

    public function boot(): void
    {
        //
    }
}
