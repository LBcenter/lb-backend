<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * Crea un usuario en la base de datos.
     */
    public function create(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Busca un usuario.
     */
    public function search(array $filters): Collection
    {
        return User::query()
            // Si viene 'id', busca por id exacto
            ->when(isset($filters['id']), function ($query) use ($filters) {
                $query->where('id', $filters['id']);
            })
            // Si viene 'name', busca con LIKE (como en SQL)
            ->when(isset($filters['name']), function ($query) use ($filters) {
                $query->where('name', 'like', '%' . $filters['name'] . '%');
            })
            // Si viene 'email', busca por coincidencia exacta
            ->when(isset($filters['email']), function ($query) use ($filters) {
                $query->where('email', $filters['email']);
            })
            // Trae también los roles para no hacer otra consulta luego (Eager Loading)
            ->with('roles') 
            ->get();
    }
}