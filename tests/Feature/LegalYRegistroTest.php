<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalYRegistroTest extends TestCase
{
    use RefreshDatabase;

    private function datosRegistro(array $extra = []): array
    {
        return array_merge([
            'name' => 'Lucía Prueba',
            'email' => 'lucia@example.com',
            'telefono' => '600111222',
            'password' => 'Secreto123!',
            'password_confirmation' => 'Secreto123!',
            'acepto_privacidad' => '1',
        ], $extra);
    }

    public function test_paginas_legales_publicas(): void
    {
        $this->get('/aviso-legal')->assertOk()->assertSee('Aviso legal');
        $this->get('/privacidad')->assertOk()->assertSee('Política de privacidad');
        $this->get('/cookies')->assertOk()->assertSee('cookies técnicas');
    }

    public function test_el_pie_enlaza_los_textos_legales(): void
    {
        $this->get('/')
            ->assertSee(route('legal.aviso'))
            ->assertSee(route('legal.privacidad'))
            ->assertSee(route('legal.cookies'));
    }

    public function test_registro_sin_aceptar_la_privacidad_falla(): void
    {
        $this->from('/registro')
            ->post('/registro', $this->datosRegistro(['acepto_privacidad' => null]))
            ->assertRedirect('/registro')
            ->assertSessionHasErrors('acepto_privacidad');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registro_guarda_cliente_y_fecha_de_aceptacion(): void
    {
        $this->post('/registro', $this->datosRegistro())->assertRedirect(route('verification.notice'));

        $usuario = User::where('email', 'lucia@example.com')->first();
        $this->assertSame('cliente', $usuario->rol);
        $this->assertNotNull($usuario->privacidad_aceptada_at);
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_el_registro_no_permite_elegir_rol(): void
    {
        $this->post('/registro', $this->datosRegistro(['rol' => 'admin']));

        $this->assertSame('cliente', User::where('email', 'lucia@example.com')->value('rol'));
    }

    public function test_el_registro_rechaza_contrasenas_debiles(): void
    {
        $debiles = [
            'Ab1!xyz',      // menos de 8 caracteres
            'secreto123!',  // sin mayúsculas
            'SECRETO123!',  // sin minúsculas
            'Secreto!!!',   // sin números
            'Secreto1234',  // sin símbolos
        ];

        foreach ($debiles as $clave) {
            $this->from('/registro')
                ->post('/registro', $this->datosRegistro(['password' => $clave, 'password_confirmation' => $clave]))
                ->assertRedirect('/registro')
                ->assertSessionHasErrors('password');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_los_requisitos_de_la_contrasena_se_explican_en_espanol(): void
    {
        $this->get('/registro')->assertSee('Mínimo 8 caracteres, con mayúsculas, minúsculas, números y algún símbolo');

        $this->from('/registro')->post('/registro', $this->datosRegistro(['password' => 'secreto', 'password_confirmation' => 'secreto']));

        $errores = implode(' ', session('errors')->get('password'));
        $this->assertStringContainsString('al menos 8 caracteres', $errores);
        $this->assertStringContainsString('una mayúscula y una minúscula', $errores);
        $this->assertStringContainsString('al menos un número', $errores);
        $this->assertStringContainsString('al menos un símbolo', $errores);
    }
}
