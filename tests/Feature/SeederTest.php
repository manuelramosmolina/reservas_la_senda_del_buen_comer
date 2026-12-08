<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_en_local_usa_las_contrasenas_de_ejemplo(): void
    {
        $this->seed();

        $this->assertTrue(Hash::check('Admin123!', User::where('email', 'admin@restaurante.test')->value('password')));
        $this->assertTrue(Hash::check('Cliente123!', User::where('email', 'cliente@restaurante.test')->value('password')));
    }

    public function test_en_el_servidor_usa_las_contrasenas_de_la_configuracion(): void
    {
        // Lo que en el servidor llega de DEMO_ADMIN_PASSWORD y DEMO_CLIENTE_PASSWORD
        config([
            'restaurante.demo.admin_password' => 'Otra-Clave-Admin-1!',
            'restaurante.demo.cliente_password' => 'Otra-Clave-Cliente-2!',
        ]);

        $this->seed();

        $admin = User::where('email', 'admin@restaurante.test')->first();
        $cliente = User::where('email', 'cliente@restaurante.test')->first();

        $this->assertTrue(Hash::check('Otra-Clave-Admin-1!', $admin->password));
        $this->assertFalse(Hash::check('Admin123!', $admin->password)); // las del repositorio ya no valen
        $this->assertTrue(Hash::check('Otra-Clave-Cliente-2!', $cliente->password));
        $this->assertTrue($admin->esAdmin());
        $this->assertTrue($cliente->hasVerifiedEmail());
    }

    public function test_en_produccion_no_deja_usar_las_contrasenas_de_ejemplo(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(RuntimeException::class);
        $this->sembrar();
    }

    public function test_en_produccion_con_contrasenas_propias_si_funciona(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config([
            'restaurante.demo.admin_password' => 'Otra-Clave-Admin-1!',
            'restaurante.demo.cliente_password' => 'Otra-Clave-Cliente-2!',
        ]);

        $this->sembrar();

        $this->assertDatabaseHas('users', ['email' => 'admin@restaurante.test', 'rol' => 'admin']);
    }

    /** Lanza el seeder directamente (en «producción», db:seed pediría confirmación por consola). */
    private function sembrar(): void
    {
        $this->app->make(DatabaseSeeder::class)->setContainer($this->app)->__invoke();
    }
}
