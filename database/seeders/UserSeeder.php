<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin preconfigurado
        User::create([
            'nombre' => 'Administrador',
            'email' => 'admin@biblioteca.com',
            'password' => Hash::make('admin123'),
            'rol' => 'administrador',
        ]);

        // Usuario de prueba
        User::create([
            'nombre' => 'Usuario Demo',
            'email' => 'usuario@biblioteca.com',
            'password' => Hash::make('usuario123'),
            'rol' => 'usuario',
        ]);
    }
}