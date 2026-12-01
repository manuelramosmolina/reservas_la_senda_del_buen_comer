<?php

namespace Tests\Feature;

use App\Enums\EstadoReserva;
use App\Models\DiaBloqueado;
use App\Models\Mesa;
use App\Models\User;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DisponibilidadTest extends TestCase
{
    use RefreshDatabase;

    private ReservaService $reservas;
    private User $usuario;

    protected function setUp(): void
    {
        parent::setUp();

        // Sábado 28/11/2026. Lun 30/11 cerrado, mar 1/12, vie 4/12, dom 27/12 (+29 días).
        Carbon::setTestNow('2026-11-28 10:00:00');

        $this->reservas = app(ReservaService::class);
        $this->usuario = User::factory()->create();

        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 2]);
        Mesa::create(['nombre' => 'I-2', 'zona' => 'interior', 'capacidad' => 4]);
        Mesa::create(['nombre' => 'I-3', 'zona' => 'interior', 'capacidad' => 6]);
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
        ], $extra);
    }

    private function assertRechaza(array $extra, string $campo): void
    {
        try {
            $this->reservas->crear($this->usuario, $this->datos($extra));
            $this->fail('Se esperaba una ValidationException en el campo '.$campo);
        } catch (ValidationException $excepcion) {
            $this->assertArrayHasKey($campo, $excepcion->errors());
        }
    }

    public function test_reserva_valida_queda_pendiente_con_mesa(): void
    {
        $reserva = $this->reservas->crear($this->usuario, $this->datos());

        $this->assertSame(EstadoReserva::Pendiente, $reserva->estado);
        $this->assertCount(1, $reserva->mesas);
    }

    public function test_asigna_la_mesa_mas_pequena_posible(): void
    {
        $reserva = $this->reservas->crear($this->usuario, $this->datos(['comensales' => 3]));

        $this->assertSame('I-2', $reserva->mesas->first()->nombre); // mesa de 4, no la de 6
    }

    public function test_lunes_cerrado(): void
    {
        $this->assertRechaza(['fecha' => '2026-11-30'], 'fecha');
    }

    public function test_dia_bloqueado_por_el_admin(): void
    {
        DiaBloqueado::create(['fecha' => '2026-12-01', 'motivo' => 'Vacaciones']);

        $this->assertRechaza(['fecha' => '2026-12-01'], 'fecha');
    }

    public function test_no_se_reserva_en_el_pasado(): void
    {
        $this->assertRechaza(['fecha' => '2026-11-27'], 'fecha');
    }

    public function test_limite_de_30_dias_de_antelacion(): void
    {
        $this->reservas->crear($this->usuario, $this->datos(['fecha' => '2026-12-27'])); // +29 días: ok
        $this->assertRechaza(['fecha' => '2026-12-29'], 'fecha');                      // +31 días: no
    }

    public function test_maximo_10_comensales(): void
    {
        $this->assertRechaza(['comensales' => 11], 'comensales');
        $this->assertRechaza(['comensales' => 0], 'comensales');
    }

    public function test_horario_de_cena_depende_del_dia(): void
    {
        // Martes: la cena acaba a las 23:00
        $this->assertRechaza(['turno' => 'cena', 'hora' => '23:30'], 'hora');
        // Viernes: hasta las 23:30
        $reserva = $this->reservas->crear($this->usuario, $this->datos([
            'fecha' => '2026-12-04', 'turno' => 'cena', 'hora' => '23:30',
        ]));
        $this->assertSame('23:30', $reserva->hora);
    }

    public function test_hora_fuera_del_turno(): void
    {
        $this->assertRechaza(['turno' => 'comida', 'hora' => '17:00'], 'hora');
    }

    public function test_une_mesas_para_grupos_grandes(): void
    {
        $reserva = $this->reservas->crear($this->usuario, $this->datos(['comensales' => 8]));

        $this->assertCount(2, $reserva->mesas); // 6 + 4 en interior
    }

    public function test_no_hay_doble_reserva_de_la_misma_mesa(): void
    {
        // Terraza: una sola mesa de 4
        $this->reservas->crear($this->usuario, $this->datos(['zona' => 'terraza', 'comensales' => 3]));

        $this->assertRechaza(['zona' => 'terraza', 'comensales' => 2], 'comensales');

        // Otro turno el mismo día sí está libre
        $otra = $this->reservas->crear($this->usuario, $this->datos([
            'zona' => 'terraza', 'turno' => 'cena', 'hora' => '21:00',
        ]));
        $this->assertNotNull($otra->id);
    }

    public function test_sin_hueco_sugiere_alternativas(): void
    {
        // Llenamos la única mesa de terraza en la comida
        $this->reservas->crear($this->usuario, $this->datos(['zona' => 'terraza', 'comensales' => 4]));

        try {
            $this->reservas->crear($this->usuario, $this->datos(['zona' => 'terraza', 'comensales' => 2]));
            $this->fail('Se esperaba una ValidationException');
        } catch (ValidationException $excepcion) {
            $mensaje = $excepcion->errors()['comensales'][0];
            $this->assertStringContainsString('interior (comida)', $mensaje);
            $this->assertStringContainsString('terraza (cena)', $mensaje);
        }
    }

    public function test_no_se_reserva_una_hora_ya_pasada_o_demasiado_cercana(): void
    {
        Carbon::setTestNow('2026-12-01 14:00:00'); // martes, durante la comida

        $this->assertRechaza(['hora' => '13:30'], 'hora'); // ya pasó
        $this->assertRechaza(['hora' => '14:15'], 'hora'); // faltan menos de 30 min

        $reserva = $this->reservas->crear($this->usuario, $this->datos(['hora' => '15:00']));
        $this->assertNotNull($reserva->id);
    }

    public function test_cancelar_libera_la_mesa(): void
    {
        $r = $this->reservas->crear($this->usuario, $this->datos(['zona' => 'terraza', 'comensales' => 4]));
        $this->assertRechaza(['zona' => 'terraza', 'comensales' => 1], 'comensales');

        $this->reservas->cambiarEstado($r, EstadoReserva::Cancelada);

        $nueva = $this->reservas->crear($this->usuario, $this->datos(['zona' => 'terraza', 'comensales' => 1]));
        $this->assertNotNull($nueva->id);
    }

    public function test_transiciones_de_estado(): void
    {
        $r = $this->reservas->crear($this->usuario, $this->datos());

        $this->reservas->cambiarEstado($r, EstadoReserva::Confirmada);
        $this->assertSame(EstadoReserva::Confirmada, $r->fresh()->estado);

        $this->expectException(ValidationException::class);
        $this->reservas->cambiarEstado($r->fresh(), EstadoReserva::Rechazada); // confirmada -> rechazada no vale
    }
}
