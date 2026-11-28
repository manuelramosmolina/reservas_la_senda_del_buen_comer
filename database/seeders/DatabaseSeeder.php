<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // SOLO para desarrollo/demo: cambia estas contraseñas antes de desplegar.
        User::updateOrCreate(
            ['email' => 'admin@restaurante.test'],
            ['name' => 'Administrador', 'password' => 'admin1234', 'rol' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'cliente@restaurante.test'],
            ['name' => 'Cliente Demo', 'password' => 'cliente1234', 'rol' => 'cliente']
        );

        $this->call(MesaSeeder::class);
    }
}
