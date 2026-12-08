<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seguridad: en producción no se permiten las contraseñas de ejemplo, que están en el repositorio
        $deEjemplo = ['Admin123!', 'Cliente123!'];
        if (app()->isProduction() && array_intersect($deEjemplo, config('restaurante.demo'))) {
            throw new RuntimeException(
                'En producción hay que poner contraseñas propias en DEMO_ADMIN_PASSWORD y DEMO_CLIENTE_PASSWORD (.env.docker).'
            );
        }

        // Usuarios de demostración. Las contraseñas salen de config/restaurante.php:
        // en local son las de ejemplo; en el servidor, las de .env.docker (que no está en Git).
        $admin = User::updateOrCreate(
            ['email' => 'admin@restaurante.test'],
            ['name' => 'Administrador', 'password' => config('restaurante.demo.admin_password'), 'rol' => 'admin']
        );

        $cliente = User::updateOrCreate(
            ['email' => 'cliente@restaurante.test'],
            ['name' => 'Cliente Demo', 'password' => config('restaurante.demo.cliente_password'), 'rol' => 'cliente']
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
