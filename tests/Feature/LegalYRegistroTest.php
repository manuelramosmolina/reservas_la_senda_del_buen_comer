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
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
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
        $this->post('/registro', $this->datosRegistro())->assertRedirect('/panel');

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
}
