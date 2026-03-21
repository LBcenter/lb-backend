<?php

namespace App\Repositories\Eloquent;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\RoleRepositoryInterface;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }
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