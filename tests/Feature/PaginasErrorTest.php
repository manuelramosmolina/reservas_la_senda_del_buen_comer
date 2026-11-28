<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginasErrorTest extends TestCase
{
    use RefreshDatabase;

    public function test_404_propia(): void
    {
        $this->get('/esta-pagina-no-existe')
            ->assertNotFound()
            ->assertSee('No encontramos esta página')
            ->assertSee('Volver a la portada');
    }

    public function test_403_propia_con_el_motivo(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente']);

        $this->actingAs($cliente)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('No tienes permiso para ver esta página')
            ->assertSee('Acceso solo para administradores.')
            ->assertSee('Ir a mi zona');
    }

    public function test_429_tras_demasiados_intentos_de_acceso(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'nadie@example.com', 'password' => 'mal']);
        }

        $this->post('/login', ['email' => 'nadie@example.com', 'password' => 'mal'])
            ->assertStatus(429)
            ->assertSee('Demasiados intentos');
    }
}
