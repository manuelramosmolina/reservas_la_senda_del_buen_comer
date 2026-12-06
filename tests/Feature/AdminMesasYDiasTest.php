<?php

namespace Tests\Feature;

use App\Models\DiaBloqueado;
use App\Models\Mesa;
use App\Models\User;
use App\Services\DisponibilidadService;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMesasYDiasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-11-28 10:00:00'); // sábado

        $this->admin = User::factory()->create(['rol' => 'admin']);
        $this->cliente = User::factory()->create(['rol' => 'cliente']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ---------- Mesas ----------

    public function test_cliente_no_gestiona_mesas(): void
    {
        $this->actingAs($this->cliente)->get('/admin/mesas')->assertForbidden();
        $this->actingAs($this->cliente)
            ->post('/admin/mesas', ['nombre' => 'X-1', 'zona' => 'interior', 'capacidad' => 2])
            ->assertForbidden();
    }

    public function test_admin_crea_una_mesa(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/mesas', ['nombre' => ' t-9 ', 'zona' => 'terraza', 'capacidad' => 6])
            ->assertRedirect('/admin/mesas');

        $this->assertDatabaseHas('mesas', ['nombre' => 'T-9', 'zona' => 'terraza', 'capacidad' => 6, 'activa' => true]);
        $this->actingAs($this->admin)->get('/admin/mesas')->assertOk()->assertSee('T-9');
    }

    public function test_nombre_de_mesa_repetido(): void
    {
        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 2]);

        $this->actingAs($this->admin)
            ->post('/admin/mesas', ['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 4])
            ->assertSessionHasErrors('nombre');
    }

    public function test_mesas_ordenadas_de_forma_natural(): void
    {
        // Se crean desordenadas y con dos cifras en una de ellas
        Mesa::create(['nombre' => 'I-10', 'zona' => 'interior', 'capacidad' => 6]);
        Mesa::create(['nombre' => 'I-9', 'zona' => 'interior', 'capacidad' => 6]);
        Mesa::create(['nombre' => 'I-11', 'zona' => 'interior', 'capacidad' => 6]);
        Mesa::create(['nombre' => 'I-2', 'zona' => 'interior', 'capacidad' => 2]);

        // Primero por capacidad y, dentro de la misma capacidad, I-9 antes que I-10
        $this->actingAs($this->admin)->get('/admin/mesas')
            ->assertOk()
            ->assertSeeInOrder(['I-2', 'I-9', 'I-10', 'I-11']);
    }

    public function test_admin_edita_una_mesa_manteniendo_su_nombre(): void
    {
        $mesa = Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 2]);

        $this->actingAs($this->admin)
            ->put("/admin/mesas/{$mesa->id}", ['nombre' => 'I-1', 'zona' => 'terraza', 'capacidad' => 4])
            ->assertSessionHasNoErrors();

        $this->assertSame(4, $mesa->fresh()->capacidad);
        $this->assertSame('terraza', $mesa->fresh()->zona);
    }

    public function test_mesa_desactivada_no_se_asigna(): void
    {
        $mesa = Mesa::create(['nombre' => 'T-1', 'zona' => 'terraza', 'capacidad' => 4]);

        $this->actingAs($this->admin)->patch("/admin/mesas/{$mesa->id}/activa");
        $this->assertFalse($mesa->fresh()->activa);

        $libre = app(DisponibilidadService::class)
            ->hayDisponibilidad(Carbon::parse('2026-12-01'), 'comida', 2, 'terraza');
        $this->assertFalse($libre);

        $this->actingAs($this->admin)->patch("/admin/mesas/{$mesa->id}/activa");
        $this->assertTrue($mesa->fresh()->activa);
    }

    // ---------- Días cerrados ----------

    public function test_admin_cierra_un_rango_de_dias(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/dias-cerrados', ['desde' => '2026-12-22', 'hasta' => '2026-12-26', 'motivo' => 'Navidad'])
            ->assertRedirect('/admin/dias-cerrados')
            ->assertSessionHas('exito');

        $this->assertSame(5, DiaBloqueado::count());
        $this->actingAs($this->admin)->get('/admin/dias-cerrados')->assertOk()->assertSee('Navidad');
    }

    public function test_cerrar_dos_veces_no_duplica(): void
    {
        $this->actingAs($this->admin)->post('/admin/dias-cerrados', ['desde' => '2026-12-01']);
        $this->actingAs($this->admin)->post('/admin/dias-cerrados', ['desde' => '2026-12-01', 'hasta' => '2026-12-02']);

        $this->assertSame(2, DiaBloqueado::count());
    }

    public function test_no_se_cierran_dias_pasados_ni_rangos_al_reves(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/dias-cerrados', ['desde' => '2026-11-20'])
            ->assertSessionHasErrors('desde');

        $this->actingAs($this->admin)
            ->post('/admin/dias-cerrados', ['desde' => '2026-12-10', 'hasta' => '2026-12-05'])
            ->assertSessionHasErrors('hasta');

        $this->assertSame(0, DiaBloqueado::count());
    }

    public function test_avisa_si_hay_reservas_en_los_dias_cerrados(): void
    {
        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 4]);
        app(ReservaService::class)->crear($this->cliente, [
            'fecha' => '2026-12-01', 'turno' => 'comida', 'hora' => '14:00', 'comensales' => 2, 'zona' => 'interior',
        ]);

        $this->actingAs($this->admin)
            ->post('/admin/dias-cerrados', ['desde' => '2026-12-01'])
            ->assertSessionHas('error');

        $this->assertSame(1, DiaBloqueado::count());
    }

    public function test_reabrir_un_dia(): void
    {
        $dia = DiaBloqueado::create(['fecha' => '2026-12-01']);

        $this->actingAs($this->admin)->delete("/admin/dias-cerrados/{$dia->id}")->assertSessionHas('exito');

        $this->assertSame(0, DiaBloqueado::count());
    }
}
