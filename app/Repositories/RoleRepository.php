<?php

namespace App\Repositories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleRepository
{
    /**
     * Obtener todos los roles disponibles para el lubricentro.
     */
    public function getAllRoles(): Collection
    {
        return Role::all();
    }

    /**
     * Buscar un rol por su nombre técnico (admin, mecanico, etc).
     */
    public function findByName(string $name): ?Role
    {
        return Role::where('name', $name)->first();
    }
}