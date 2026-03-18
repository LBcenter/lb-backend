<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin', 'description' => 'Acceso total al sistema']);
    	Role::create(['name' => 'mecanico', 'description' => 'Realiza servicios y cambios de aceite']);
    	Role::create(['name' => 'vendedor', 'description' => 'Atención al cliente y ventas']);
    }
}
