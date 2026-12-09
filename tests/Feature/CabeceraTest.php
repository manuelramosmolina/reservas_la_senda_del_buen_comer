<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CabeceraTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_invitado_ve_entrar_y_el_selector_de_idioma(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Entrar')
            ->assertSee(route('idioma', 'es'))
            ->assertSee(route('idioma', 'en'))
            ->assertDontSee('usuario__inicial');
    }

    public function test_el_usuario_con_sesion_se_ve_con_su_inicial_y_su_nombre_de_pila(): void
    {
        $usuario = User::factory()->create(['name' => 'Francisco Javier López', 'rol' => 'cliente']);

        $this->actingAs($usuario)->get('/')
            ->assertOk()
            ->assertSee('aria-hidden="true">F</span>', false)
            ->assertSee('usuario__nombre text-truncate">Francisco</span>', false)
            ->assertSee('Salir')
            ->assertDontSee('>Entrar<', false);
    }

    public function test_el_boton_para_ver_la_contrasena_tiene_sus_textos_en_cada_idioma(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-texto-mostrar-clave="Mostrar contraseña"', false)
            ->assertSee('data-texto-ocultar-clave="Ocultar contraseña"', false);

        $this->withSession(['idioma' => 'en'])->get('/login')
            ->assertOk()
            ->assertSee('data-texto-mostrar-clave="Show password"', false)
            ->assertSee('data-texto-ocultar-clave="Hide password"', false);
    }

    public function test_los_archivos_propios_llevan_version_para_no_usar_copias_viejas(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('css/senda.css?v='.filemtime(public_path('css/senda.css')), false)
            ->assertSee('js/senda.js?v='.filemtime(public_path('js/senda.js')), false);
    }

    public function test_el_nombre_de_pila_es_la_primera_palabra_del_nombre(): void
    {
        $this->assertSame('Ana', (new User(['name' => 'Ana']))->nombrePila());
        $this->assertSame('María', (new User(['name' => '  María del Carmen ']))->nombrePila());
        $this->assertSame('Á', (new User(['name' => 'álvaro Pérez']))->inicial());
    }

    public function test_cambiar_de_idioma_lo_guarda_y_vuelve_a_la_misma_pagina(): void
    {
        $this->from('/aviso-legal')
            ->get('/idioma/en')
            ->assertRedirect('/aviso-legal')
            ->assertSessionHas('idioma', 'en');

        $this->get('/')->assertSee('<html lang="en"', false);
    }

    public function test_el_espanol_es_el_idioma_por_defecto(): void
    {
        $this->get('/')->assertSee('<html lang="es"', false);
    }

    public function test_un_idioma_que_no_existe_da_404(): void
    {
        $this->get('/idioma/fr')->assertNotFound();
        $this->assertNull(session('idioma'));
    }
}
