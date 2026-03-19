<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Importamos las interfaces e implementaciones
use App\Repositories\Eloquent\ProductRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\Eloquent\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // 1. Vinculamos la Base (Opcional, pero buena práctica)
        // Nota: Como BaseRepository es 'abstract', no se puede instanciar sola,
        // pero registramos la interface por si acaso.
        
        // 2. Registramos el UserRepository (Lo que ya tienes hecho)
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);

        // 3. AQUÍ irán los nuevos repositorios (Ej: ProductRepository)
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}