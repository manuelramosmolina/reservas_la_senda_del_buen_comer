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
            ->assertSessionHas('success');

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

    public function test_estado_no_valido(): void
    {
        $r = $this->reserva();

        $this->actingAs($this->admin)
            ->patch("/admin/reservas/{$r->id}/estado", ['estado' => 'pendiente'])
            ->assertSessionHasErrors('estado');
    }
}
