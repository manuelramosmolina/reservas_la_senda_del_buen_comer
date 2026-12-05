<?php

namespace Tests\Feature;

use App\Enums\EstadoReserva;
use App\Mail\ReservaConfirmada;
use App\Models\Mesa;
use App\Models\User;
use App\Services\NotificadorReservas;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Web en español e inglés: el panel del administrador queda solo en español. */
class IdiomaTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function enIngles(): static
    {
        return $this->withSession(['idioma' => 'en']);
    }

    public function test_la_portada_se_ve_en_ingles(): void
    {
        $this->enIngles()->get('/')
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Book a table')
            ->assertSee('Chargrilled meats and market cooking')
            ->assertSee('Opening hours')
            ->assertDontSee('Reservar mesa');
    }

    public function test_sin_elegir_idioma_la_web_sale_en_espanol(): void
    {
        $this->get('/')->assertSee('Reservar mesa')->assertDontSee('Book a table');
    }

    public function test_los_formularios_y_sus_errores_salen_en_ingles(): void
    {
        $this->enIngles()->get('/registro')->assertSee('Create account')->assertSee('At least 8 characters');

        $this->enIngles()->from('/registro')->post('/registro', [
            'name' => '', 'email' => 'lucia@example.com', 'password' => 'secreto', 'password_confirmation' => 'secreto',
        ]);

        $errores = session('errors');
        $this->assertSame('Enter your name.', $errores->first('name'));
        $this->assertStringContainsString('at least 8 characters', implode(' ', $errores->get('password')));
        $this->assertStringContainsString('at least one symbol', implode(' ', $errores->get('password')));
    }

    public function test_los_textos_legales_estan_traducidos(): void
    {
        $this->enIngles()->get('/privacidad')->assertSee('Privacy policy')->assertSee('Data controller');
        $this->enIngles()->get('/aviso-legal')->assertSee('Legal notice');
        $this->enIngles()->get('/cookies')->assertSee('technical cookies');
    }

    public function test_al_registrarse_se_guarda_el_idioma_en_el_que_navegaba(): void
    {
        $this->enIngles()->post('/registro', [
            'name' => 'Lucy', 'email' => 'lucy@example.com', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!',
            'acepto_privacidad' => '1',
        ]);

        $this->assertSame('en', User::where('email', 'lucy@example.com')->value('idioma'));
    }

    public function test_cambiar_de_idioma_con_sesion_lo_guarda_en_la_cuenta(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)->get('/idioma/en');

        $this->assertSame('en', $usuario->fresh()->idioma);
    }

    public function test_los_emails_se_envian_en_el_idioma_del_cliente(): void
    {
        Carbon::setTestNow('2026-11-28 10:00:00');
        Mail::fake();
        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 4]);
        $cliente = User::factory()->create(['name' => 'Lucy', 'idioma' => 'en']);

        $reserva = app(ReservaService::class)->crear($cliente, [
            'fecha' => '2026-12-01', 'turno' => 'comida', 'hora' => '14:00', 'comensales' => 2, 'zona' => 'interior',
        ]);
        $reserva->update(['estado' => EstadoReserva::Confirmada]);
        app(NotificadorReservas::class)->cambioDeEstado($reserva);

        Mail::assertSent(ReservaConfirmada::class, fn ($correo) => $correo->locale === 'en');

        $email = (new ReservaConfirmada($reserva))->locale('en');
        $email->assertHasSubject('Your booking is confirmed · '.config('restaurante.nombre'));
        $email->assertSeeInHtml('Hello Lucy,');
        $email->assertSeeInHtml('Tuesday, 1 December');
        $email->assertSeeInHtml('lunch');
    }

    public function test_el_panel_del_administrador_sigue_en_espanol(): void
    {
        $admin = User::factory()->create(['rol' => 'admin']);

        $this->actingAs($admin)->enIngles()->get('/admin/mesas')->assertOk()->assertSee('Nueva mesa');
    }
}
