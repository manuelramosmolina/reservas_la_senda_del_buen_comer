<?php

namespace Tests\Feature;

use App\Enums\EstadoReserva;
use App\Models\Mesa;
use App\Models\Reserva;
use App\Models\User;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaClienteTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-11-28 10:00:00'); // sábado

        $this->cliente = User::factory()->create(['rol' => 'cliente']);

        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 4]);
        Mesa::create(['nombre' => 'T-1', 'zona' => 'terraza', 'capacidad' => 4]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function datos(array $extra = []): array
    {
        return array_merge([
            'fecha' => '2026-12-01', // martes
            'turno' => 'comida',
            'hora' => '14:00',
            'comensales' => 2,
            'zona' => 'interior',
            'notas' => 'Una trona, por favor',
        ], $extra);
    }

    // ---------- Horas de hoy en el formulario ----------

    public function test_hoy_con_horas_libres_se_sugiere_hoy(): void
    {
        Carbon::setTestNow('2026-11-29 22:00:00'); // domingo, la cena acaba a las 23:30

        $this->actingAs($this->cliente)->get('/reservas/nueva')
            ->assertOk()
            ->assertSee('value="2026-11-29"', false)
            ->assertSee('"22:30"', false); // hora mínima de hoy: 22:00 + 30 min
    }

    public function test_si_hoy_ya_no_quedan_horas_se_sugiere_el_siguiente_dia_abierto(): void
    {
        Carbon::setTestNow('2026-11-29 23:10:00'); // domingo: 23:10 + 30 min ya pasa de las 23:30

        $this->actingAs($this->cliente)->get('/reservas/nueva')
            ->assertOk()
            ->assertSee('value="2026-12-01"', false) // el lunes 30 cierra: martes 1
            ->assertSee('"23:40"', false);           // hora mínima de hoy: ya no cabe ninguna de la cena
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/reservas/nueva')->assertRedirect('/login');
        $this->post('/reservas', $this->datos())->assertRedirect('/login');
    }

    public function test_cliente_ve_el_formulario(): void
    {
        $this->actingAs($this->cliente)
            ->get('/reservas/nueva')
            ->assertOk()
            ->assertSee('Reservar mesa');
    }

    public function test_cliente_crea_una_reserva(): void
    {
        $this->actingAs($this->cliente)
            ->post('/reservas', $this->datos())
            ->assertRedirect('/mis-reservas')
            ->assertSessionHas('exito');

        $this->assertDatabaseHas('reservas', [
            'user_id' => $this->cliente->id,
            'turno' => 'comida',
            'hora' => '14:00',
            'estado' => 'pendiente',
            'notas' => 'Una trona, por favor',
        ]);
    }

    public function test_datos_con_formato_incorrecto(): void
    {
        $this->actingAs($this->cliente)
            ->from('/reservas/nueva')
            ->post('/reservas', $this->datos(['turno' => 'desayuno', 'hora' => 'mediodia', 'zona' => 'azotea']))
            ->assertRedirect('/reservas/nueva')
            ->assertSessionHasErrors(['turno', 'hora', 'zona']);
    }

    public function test_regla_de_negocio_lunes_cerrado(): void
    {
        $this->actingAs($this->cliente)
            ->from('/reservas/nueva')
            ->post('/reservas', $this->datos(['fecha' => '2026-11-30']))
            ->assertRedirect('/reservas/nueva')
            ->assertSessionHasErrors('fecha');

        $this->assertDatabaseCount('reservas', 0);
    }

    public function test_sin_mesas_libres_muestra_error(): void
    {
        $this->actingAs($this->cliente)->post('/reservas', $this->datos(['zona' => 'terraza']));

        $this->actingAs($this->cliente)
            ->from('/reservas/nueva')
            ->post('/reservas', $this->datos(['zona' => 'terraza']))
            ->assertSessionHasErrors('comensales');
    }

    public function test_listado_muestra_solo_las_reservas_propias(): void
    {
        $otro = User::factory()->create();
        $servicio = app(ReservaService::class);
        $servicio->crear($this->cliente, $this->datos(['notas' => 'MI-RESERVA']));
        $servicio->crear($otro, $this->datos(['zona' => 'terraza', 'notas' => 'RESERVA-AJENA']));

        $this->actingAs($this->cliente)
            ->get('/mis-reservas')
            ->assertOk()
            ->assertSee('MI-RESERVA')
            ->assertDontSee('RESERVA-AJENA');
    }

    public function test_cliente_cancela_su_reserva(): void
    {
        $reserva = app(ReservaService::class)->crear($this->cliente, $this->datos());

        $this->actingAs($this->cliente)
            ->patch("/reservas/{$reserva->id}/cancelar")
            ->assertSessionHas('exito');

        $this->assertSame(EstadoReserva::Cancelada, $reserva->fresh()->estado);
    }

    public function test_no_puede_cancelar_reservas_ajenas(): void
    {
        $otro = User::factory()->create();
        $reserva = app(ReservaService::class)->crear($otro, $this->datos());

        $this->actingAs($this->cliente)
            ->patch("/reservas/{$reserva->id}/cancelar")
            ->assertForbidden();

        $this->assertSame(EstadoReserva::Pendiente, $reserva->fresh()->estado);
    }

    public function test_no_se_cancela_online_con_menos_de_2_horas(): void
    {
        $reserva = app(ReservaService::class)->crear($this->cliente, $this->datos()); // 01/12 14:00

        Carbon::setTestNow('2026-12-01 12:30:00'); // falta hora y media

        $this->actingAs($this->cliente)
            ->patch("/reservas/{$reserva->id}/cancelar")
            ->assertSessionHas('error');

        $this->assertSame(EstadoReserva::Pendiente, Reserva::find($reserva->id)->estado);
    }

    public function test_el_formulario_muestra_las_politicas(): void
    {
        $this->actingAs($this->cliente)
            ->get('/reservas/nueva')
            ->assertSee('Antes de reservar, ten en cuenta')
            ->assertSee('15 minutos');
    }

    public function test_no_se_cancela_una_reserva_pasada(): void
    {
        $reserva = app(ReservaService::class)->crear($this->cliente, $this->datos());

        Carbon::setTestNow('2026-12-05 10:00:00'); // ya pasó

        $this->actingAs($this->cliente)
            ->patch("/reservas/{$reserva->id}/cancelar")
            ->assertSessionHas('error');

        $this->assertSame(EstadoReserva::Pendiente, Reserva::find($reserva->id)->estado);
    }
}
