<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;

// 1. Extendemos del Padre (BaseRepository) e implementamos el contrato
class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        // 2. Inyectamos el modelo User al constructor del padre
        parent::__construct($model);
    }

    /**
     * Sobrescribimos el create para incluir el Hash de la contraseña.
     * Esto es como un @Override en Java.
     */
    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        
        // Llamamos al create del padre (BaseRepository)
        /** @var User $user */
        $user = parent::create($data);

        return $user;
    }

    /**
     * Este método es específico de usuarios, no está en el BaseRepository.
     */
    public function search(array $filters): Collection
    {
        return $this->model->query()
            ->when(isset($filters['id']), function ($query) use ($filters) {
                $query->where('id', $filters['id']);
            })
            ->when(isset($filters['name']), function ($query) use ($filters) {
                $query->where('name', 'like', '%' . $filters['name'] . '%');
            })
            ->when(isset($filters['email']), function ($query) use ($filters) {
                $query->where('email', $filters['email']);
            })
            ->with('roles') 
            ->get();
    }
}