<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Importamos las interfaces e implementaciones
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Eloquent\ProductRepository;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\Eloquent\RoleRepository;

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

        // 3. Registramos los demás repositorios
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}