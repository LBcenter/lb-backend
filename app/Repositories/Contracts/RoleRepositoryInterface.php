<?php

namespace App\Repositories\Contracts;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Obtener todos los roles disponibles para el lubricentro.
     */
    public function getAllRoles(): Collection;

    /**
     * Buscar un rol por su nombre técnico (admin, mecanico, etc).
     */
    public function findByName(string $name): ?Role;
}
