<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Interface UserRepositoryInterface
 * * Al extender de BaseRepositoryInterface, esta interfaz ya "promete" 
 * que tendrá los métodos all(), find(), create(), update() y delete().
 */
interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Definimos los métodos que son ÚNICOS para el modelo User.
     * En Java, esto sería como añadir métodos personalizados a tu JpaRepository.
     */
    public function search(array $filters): Collection;

    public function create(array $details): \App\Models\User;
}