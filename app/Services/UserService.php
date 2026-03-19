<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\RoleRepository;

class UserService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly RoleRepository $roleRepository
    ) {}

    public function registerWorker(array $data, string $roleName): User
    {
        // 1. Delegamos la creación al UserRepository
        $user = $this->userRepository->create($data);

        // 2. Buscamos el rol en el RoleRepository
        $role = $this->roleRepository->findByName($roleName);

        // 3. Asignamos el rol
        if ($role) {
            $user->roles()->attach($role->id);
        }

        return $user;
    }
}