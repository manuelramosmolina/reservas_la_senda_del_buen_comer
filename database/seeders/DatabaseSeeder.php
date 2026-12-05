<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // SOLO para desarrollo/demo: cambia estas contraseñas antes de desplegar.
        $admin = User::updateOrCreate(
            ['email' => 'admin@restaurante.test'],
            ['name' => 'Administrador', 'password' => 'Admin123!', 'rol' => 'admin']
        );

        $cliente = User::updateOrCreate(
            ['email' => 'cliente@restaurante.test'],
            ['name' => 'Cliente Demo', 'password' => 'Cliente123!', 'rol' => 'cliente']
        );

        // Los usuarios de prueba ya tienen el correo confirmado
        foreach ([$admin, $cliente] as $usuario) {
            if (! $usuario->hasVerifiedEmail()) {
                $usuario->markEmailAsVerified();
            }
        }

        $this->call(MesaSeeder::class);
    }
}
