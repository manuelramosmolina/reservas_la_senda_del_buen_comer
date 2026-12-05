<?php

namespace Tests\Feature;

use App\Models\Mesa;
use App\Models\Reserva;
use App\Models\User;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** La contraseña de los usuarios de la factory es "password". */
class PerfilTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-11-28 10:00:00');
        $this->cliente = User::factory()->create(['rol' => 'cliente', 'email' => 'ana@example.com']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function reservaDe(User $usuario): Reserva
    {
        Mesa::firstOrCreate(['nombre' => 'I-1'], ['zona' => 'interior', 'capacidad' => 4]);

        return app(ReservaService::class)->crear($usuario, [
            'fecha' => '2026-12-01', 'turno' => 'comida', 'hora' => '14:00', 'comensales' => 2, 'zona' => 'interior',
        ]);
    }

    public function test_el_perfil_requiere_sesion(): void
    {
        $this->get('/perfil')->assertRedirect('/login');
    }

    public function test_el_cliente_ve_su_perfil(): void
    {
        $this->actingAs($this->cliente)->get('/perfil')->assertOk()->assertSee('ana@example.com');
    }

    public function test_actualiza_sus_datos(): void
    {
        $this->actingAs($this->cliente)
            ->put('/perfil', ['name' => 'Ana Nueva', 'email' => 'ANA.NUEVA@example.com', 'telefono' => '611 222 333'])
            ->assertSessionHas('exito');

        $usuario = $this->cliente->fresh();
        $this->assertSame('Ana Nueva', $usuario->name);
        $this->assertSame('ana.nueva@example.com', $usuario->email);
        $this->assertSame('611222333', $usuario->telefono);
    }

    public function test_no_puede_usar_el_email_de_otro(): void
    {
        User::factory()->create(['email' => 'otro@example.com']);

        $this->actingAs($this->cliente)
            ->put('/perfil', ['name' => 'Ana', 'email' => 'otro@example.com'])
            ->assertSessionHasErrorsIn('datos', 'email');

        $this->assertSame('ana@example.com', $this->cliente->fresh()->email);
    }

    public function test_cambia_la_contrasena_con_la_actual_correcta(): void
    {
        $this->actingAs($this->cliente)
            ->put('/perfil/password', [
                'password_actual' => 'password',
                'password' => 'Nueva-clave-1',
                'password_confirmation' => 'Nueva-clave-1',
            ])
            ->assertSessionHas('exito');

        $this->assertTrue(Hash::check('Nueva-clave-1', $this->cliente->fresh()->password));
    }

    public function test_no_cambia_la_contrasena_si_la_actual_es_incorrecta(): void
    {
        $this->actingAs($this->cliente)
            ->put('/perfil/password', [
                'password_actual' => 'equivocada',
                'password' => 'Nueva-clave-1',
                'password_confirmation' => 'Nueva-clave-1',
            ])
            ->assertSessionHasErrorsIn('password', 'password_actual');

        $this->assertTrue(Hash::check('password', $this->cliente->fresh()->password));
    }

    public function test_descarga_sus_datos_y_solo_los_suyos(): void
    {
        $this->reservaDe($this->cliente);
        $otro = User::factory()->create(['email' => 'otro@example.com']);

        $respuesta = $this->actingAs($this->cliente)->get('/perfil/mis-datos');

        $respuesta->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="mis-datos-reservas.json"')
            ->assertJsonPath('usuario.email', 'ana@example.com')
            ->assertJsonCount(1, 'reservas')
            ->assertJsonPath('reservas.0.mesas.0', 'I-1');
        $this->assertStringNotContainsString($otro->email, $respuesta->getContent());
    }

    public function test_borrar_cuenta_exige_la_contrasena(): void
    {
        $this->actingAs($this->cliente)
            ->delete('/perfil', ['password_confirmar' => 'equivocada'])
            ->assertSessionHasErrorsIn('borrar', 'password_confirmar');

        $this->assertNotNull($this->cliente->fresh());
    }

    public function test_borrar_cuenta_elimina_sus_reservas_y_libera_la_mesa(): void
    {
        $reserva = $this->reservaDe($this->cliente);

        $this->actingAs($this->cliente)
            ->delete('/perfil', ['password_confirmar' => 'password'])
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($this->cliente->fresh());
        $this->assertNull(Reserva::find($reserva->id));
        $this->assertDatabaseCount('mesa_reserva', 0);

        // La mesa vuelve a estar disponible para otro cliente
        $this->assertNotNull($this->reservaDe(User::factory()->create())->id);
    }

    public function test_el_ultimo_administrador_no_puede_borrarse(): void
    {
        $admin = User::factory()->create(['rol' => 'admin']);

        $this->actingAs($admin)
            ->delete('/perfil', ['password_confirmar' => 'password'])
            ->assertSessionHas('error');

        $this->assertNotNull($admin->fresh());
    }

    public function test_un_administrador_puede_borrarse_si_hay_otro(): void
    {
        User::factory()->create(['rol' => 'admin']);
        $admin = User::factory()->create(['rol' => 'admin']);

        $this->actingAs($admin)->delete('/perfil', ['password_confirmar' => 'password']);

        $this->assertNull($admin->fresh());
    }

    public function test_no_cambia_a_una_contrasena_debil(): void
    {
        $this->actingAs($this->cliente)
            ->put('/perfil/password', [
                'password_actual' => 'password',
                'password' => 'nuevaclave',
                'password_confirmation' => 'nuevaclave',
            ])
            ->assertSessionHasErrorsIn('password', 'password');

        $this->assertTrue(Hash::check('password', $this->cliente->fresh()->password));
    }
}
