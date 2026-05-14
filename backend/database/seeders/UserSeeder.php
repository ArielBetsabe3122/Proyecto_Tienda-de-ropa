<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador
        User::firstOrCreate(
            ['email' => 'admin@tienda.com'],
            [
                'name'     => 'Administrador',
                'password' => Hash::make('admin123'),
                'rol'      => 'admin',
            ]
        );

        // Usuario cliente de prueba
        User::firstOrCreate(
            ['email' => 'cliente@tienda.com'],
            [
                'name'      => 'Cliente Demo',
                'password'  => Hash::make('cliente123'),
                'rol'       => 'cliente',
                'telefono'  => '5555555555',
                'direccion' => 'Calle Falsa 123',
            ]
        );
    }
}
