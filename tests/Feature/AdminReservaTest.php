<?php

namespace Tests\Feature;

use App\Enums\EstadoReserva;
use App\Models\Mesa;
use App\Models\User;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReservaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cliente;
    private ReservaService $servicio;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-11-28 10:00:00'); // sábado

        $this->admin = User::factory()->create(['rol' => 'admin']);
        $this->cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Ana Cliente']);
        $this->servicio = app(ReservaService::class);

        Mesa::create(['nombre' => 'T-1', 'zona' => 'terraza', 'capacidad' => 4]);
        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 4]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function reserva(array $extra = [])
    {
        return $this->servicio->crear($this->cliente, array_merge([
            'fecha' => '2026-12-01', // martes
            'turno' => 'comida',
            'hora' => '14:00',
            'comensales' => 2,
            'zona' => 'terraza',
        ], $extra));
    }

    public function test_cliente_no_entra_al_panel(): void
    {
        $this->actingAs($this->cliente)->get('/admin')->assertForbidden();
    }

    public function test_cliente_no_puede_cambiar_estados(): void
    {
        $r = $this->reserva();

        $this->actingAs($this->cliente)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'confirmada'])
            ->assertForbidden();

        $this->assertSame(EstadoReserva::Pendiente, $r->fresh()->estado);
    }

    public function test_admin_ve_las_reservas_del_dia_y_las_pendientes(): void
    {
        $this->reserva(['notas' => 'Cumpleaños']);

        $this->actingAs($this->admin)
            ->get('/admin?fecha=2026-12-01')
            ->assertOk()
            ->assertSee('Ana Cliente')
            ->assertSee('Cumpleaños')
            ->assertSee('Pendientes de confirmar');
    }

    public function test_fecha_incorrecta_en_la_url_usa_hoy(): void
    {
        $this->actingAs($this->admin)->get('/admin?fecha=no-es-fecha')->assertOk();
        $this->actingAs($this->admin)->get('/admin?fecha=2026-13-45')->assertOk();
    }

    public function test_admin_confirma_una_reserva(): void
    {
        $r = $this->reserva();

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'confirmada'])
            ->assertSessionHas('exito');

        $this->assertSame(EstadoReserva::Confirmada, $r->fresh()->estado);
    }

    public function test_rechazar_libera_la_mesa(): void
    {
        $r = $this->reserva(['comensales' => 4]);

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'rechazada']);

        $this->assertSame(EstadoReserva::Rechazada, $r->fresh()->estado);
        $this->assertNotNull($this->reserva()->id); // la terraza vuelve a estar libre
    }

    public function test_transicion_no_permitida_muestra_error(): void
    {
        $r = $this->reserva();
        $this->servicio->cambiarEstado($r, EstadoReserva::Rechazada);

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'confirmada'])
            ->assertSessionHas('error');

        $this->assertSame(EstadoReserva::Rechazada, $r->fresh()->estado);
    }

    public function test_admin_abre_la_ficha_de_una_reserva(): void
    {
        $r = $this->reserva(['notas' => 'Mesa junto a la ventana']);

        $this->actingAs($this->admin)
            ->get("/admin/reservas/{$r->id}")
            ->assertOk()
            ->assertSee('Ana Cliente')
            ->assertSee('Mesa junto a la ventana')
            ->assertSee('Confirmar');
    }

    public function test_cliente_no_abre_fichas_del_admin(): void
    {
        $r = $this->reserva();

        $this->actingAs($this->cliente)->get("/admin/reservas/{$r->id}")->assertForbidden();
    }

    public function test_filtros_de_un_clic(): void
    {
        $this->reserva(['notas' => 'RESERVA-COMIDA']);
        $this->reserva(['turno' => 'cena', 'hora' => '21:00', 'notas' => 'RESERVA-CENA']);

        $this->actingAs($this->admin)
            ->get('/admin?fecha=2026-12-01&turno=cena')
            ->assertOk()
            ->assertSee('RESERVA-CENA')
            ->assertDontSee('RESERVA-COMIDA');

        $this->actingAs($this->admin)
            ->get('/admin?fecha=2026-12-01&estado=confirmada')
            ->assertOk()
            ->assertDontSee('RESERVA-CENA');
    }

    public function test_tira_de_dias_marca_el_lunes_cerrado(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('cerrado'); // lunes 30/11 dentro de la tira
    }

    public function test_no_presentado_solo_despues_de_la_hora(): void
    {
        $r = $this->reserva(); // 01/12 14:00
        $this->servicio->cambiarEstado($r, EstadoReserva::Confirmada);

        // Antes de la hora: no se permite
        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'ausente'])
            ->assertSessionHas('error');
        $this->assertSame(EstadoReserva::Confirmada, $r->fresh()->estado);

        // Pasada la hora: sí, y la ficha del cliente lo recuerda en su próxima reserva
        Carbon::setTestNow('2026-12-01 14:30:00');
        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'ausente'])
            ->assertSessionHas('exito');
        $this->assertSame(EstadoReserva::NoPresentado, $r->fresh()->estado);

        $nueva = $this->reserva(['fecha' => '2026-12-04']);
        $this->actingAs($this->admin)
            ->get("/admin/reservas/{$nueva->id}")
            ->assertSee('No se presentó en 1 reserva(s)');
    }

    public function test_en_dias_pasados_solo_se_marca_no_presentado(): void
    {
        $confirmada = $this->reserva(); // 01/12 14:00
        $this->servicio->cambiarEstado($confirmada, EstadoReserva::Confirmada);
        $pendiente = $this->reserva(['hora' => '13:30', 'zona' => 'interior']);

        Carbon::setTestNow('2026-12-02 10:00:00'); // al día siguiente

        foreach ([[$confirmada, 'cancelada'], [$pendiente, 'confirmada'], [$pendiente, 'rechazada']] as [$r, $estado]) {
            $this->actingAs($this->admin)
                ->patch("/admin/reservas/{$r->id}/estado", ['estado' => $estado])
                ->assertSessionHas('error');
        }
        $this->assertSame(EstadoReserva::Confirmada, $confirmada->fresh()->estado);
        $this->assertSame(EstadoReserva::Pendiente, $pendiente->fresh()->estado);

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$confirmada->id}/estado", ['estado' => 'ausente'])
            ->assertSessionHas('exito');
        $this->assertSame(EstadoReserva::NoPresentado, $confirmada->fresh()->estado);
    }

    public function test_la_agenda_de_un_dia_pasado_no_ofrece_confirmar_ni_cancelar(): void
    {
        $confirmada = $this->reserva();
        $this->servicio->cambiarEstado($confirmada, EstadoReserva::Confirmada);
        $this->reserva(['hora' => '13:30', 'zona' => 'interior']); // se queda pendiente

        Carbon::setTestNow('2026-12-02 10:00:00');

        $this->actingAs($this->admin)
            ->get('/admin?fecha=2026-12-01')
            ->assertOk()
            ->assertDontSee('value="confirmada"', false)
            ->assertDontSee('value="cancelada"', false)
            ->assertSee('value="ausente"', false)
            ->assertSee('Quedó sin confirmar');
    }

    public function test_no_presentado_libera_la_mesa(): void
    {
        $r = $this->reserva(['comensales' => 4]); // llena la terraza
        $this->servicio->cambiarEstado($r, EstadoReserva::Confirmada);

        Carbon::setTestNow('2026-12-01 14:20:00');
        $this->servicio->cambiarEstado($r, EstadoReserva::NoPresentado);

        // La mesa vuelve a estar libre para el resto del turno
        $this->assertNotNull($this->reserva(['hora' => '15:00'])->id);
    }

    // ---------- Reservas de hoy cuya hora ya pasó ----------

    public function test_pendiente_de_hoy_aun_a_tiempo_sigue_en_el_aviso(): void
    {
        $this->reserva(); // 01/12 14:00, pendiente
        Carbon::setTestNow('2026-12-01 12:00:00');

        $this->actingAs($this->admin)->get('/admin?fecha=2026-12-01')
            ->assertOk()
            ->assertSee('1 reserva(s) pendiente(s) de confirmar')
            ->assertSee('value="confirmada"', false);
    }

    public function test_pendiente_de_hoy_con_la_hora_pasada_queda_sin_confirmar(): void
    {
        $this->reserva(); // 01/12 14:00, nadie la confirmó
        Carbon::setTestNow('2026-12-01 22:30:00');

        $this->actingAs($this->admin)->get('/admin?fecha=2026-12-01')
            ->assertOk()
            ->assertSee('Pendientes de confirmar: ninguna')
            ->assertSee('Quedó sin confirmar')
            ->assertDontSee('value="confirmada"', false)
            ->assertDontSee('value="rechazada"', false);
    }

    public function test_no_se_confirma_ni_rechaza_una_pendiente_cuya_hora_paso(): void
    {
        $r = $this->reserva(); // 01/12 14:00
        Carbon::setTestNow('2026-12-01 22:30:00');

        foreach (['confirmada', 'rechazada'] as $estado) {
            $this->actingAs($this->admin)
                ->patch("/admin/reservas/{$r->id}/estado", ['estado' => $estado])
                ->assertSessionHas('error');
        }
        $this->assertSame(EstadoReserva::Pendiente, $r->fresh()->estado);
    }

    public function test_confirmada_cuya_hora_paso_solo_admite_no_presentado(): void
    {
        $r = $this->reserva(); // 01/12 14:00
        $this->servicio->cambiarEstado($r, EstadoReserva::Confirmada);
        Carbon::setTestNow('2026-12-01 15:00:00');

        $this->actingAs($this->admin)->get('/admin?fecha=2026-12-01')
            ->assertDontSee('value="cancelada"', false)
            ->assertSee('value="ausente"', false);

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'cancelada'])
            ->assertSessionHas('error');
        $this->assertSame(EstadoReserva::Confirmada, $r->fresh()->estado);
    }

    public function test_estado_no_valido(): void
    {
        $r = $this->reserva();

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'pendiente'])
            ->assertSessionHasErrors('estado');
    }
}
