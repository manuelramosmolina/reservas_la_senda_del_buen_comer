<?php

namespace Tests\Feature;

use App\Enums\EstadoReserva;
use App\Mail\ReservaConfirmada;
use App\Mail\ReservaRecibida;
use App\Mail\ReservaRechazada;
use App\Models\Mesa;
use App\Models\Reserva;
use App\Models\User;
use App\Services\ReservaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailsReservaTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-11-28 10:00:00');
        Mail::fake();

        $this->cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Ana', 'email' => 'ana@example.com']);
        $this->admin = User::factory()->create(['rol' => 'admin']);
        Mesa::create(['nombre' => 'I-1', 'zona' => 'interior', 'capacidad' => 4]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function reservar(): Reserva
    {
        $this->actingAs($this->cliente)->post('/reservas', [
            'fecha' => '2026-12-01', 'turno' => 'comida', 'hora' => '14:00', 'comensales' => 2, 'zona' => 'interior',
        ]);

        return Reserva::firstOrFail();
    }

    public function test_al_reservar_el_cliente_recibe_el_email_de_recibida(): void
    {
        $this->reservar();

        Mail::assertSent(ReservaRecibida::class, fn ($correo) => $correo->hasTo('ana@example.com'));
        Mail::assertSentCount(1);
    }

    public function test_al_confirmar_recibe_el_email_de_confirmada(): void
    {
        $reserva = $this->reservar();

        $this->actingAs($this->admin)->patch("/admin/reservas/{$reserva->id}/estado", ['estado' => 'confirmada']);

        Mail::assertSent(ReservaConfirmada::class, fn ($correo) => $correo->hasTo('ana@example.com')
            && $correo->reserva->is($reserva));
    }

    public function test_al_rechazar_recibe_el_email_de_rechazada(): void
    {
        $reserva = $this->reservar();

        $this->actingAs($this->admin)->patch("/admin/reservas/{$reserva->id}/estado", ['estado' => 'rechazada']);

        Mail::assertSent(ReservaRechazada::class);
        Mail::assertNotSent(ReservaConfirmada::class);
    }

    public function test_cancelar_no_envia_emails_de_estado(): void
    {
        $reserva = $this->reservar();

        $this->actingAs($this->cliente)->patch("/reservas/{$reserva->id}/cancelar");

        Mail::assertNotSent(ReservaConfirmada::class);
        Mail::assertNotSent(ReservaRechazada::class);
    }

    public function test_si_no_hay_mesa_no_se_envia_nada(): void
    {
        $this->reservar(); // ocupa la única mesa
        $otro = User::factory()->create();

        $this->actingAs($otro)->post('/reservas', [
            'fecha' => '2026-12-01', 'turno' => 'comida', 'hora' => '14:30', 'comensales' => 2, 'zona' => 'interior',
        ])->assertSessionHasErrors('comensales');

        Mail::assertSentCount(1); // solo el de la primera reserva
    }

    public function test_el_contenido_del_email_de_confirmada(): void
    {
        $reserva = app(ReservaService::class)->crear($this->cliente, [
            'fecha' => '2026-12-01', 'turno' => 'comida', 'hora' => '14:00', 'comensales' => 3, 'zona' => 'interior',
        ]);

        $email = new ReservaConfirmada($reserva);

        $email->assertHasSubject('Tu reserva está confirmada · '.config('restaurante.nombre'));
        $email->assertSeeInHtml('Hola, Ana');
        $email->assertSeeInHtml('Martes 1 de diciembre');
        $email->assertSeeInHtml('14:00');
        $email->assertSeeInHtml(config('restaurante.telefono'));
    }

    public function test_si_falla_el_correo_la_reserva_se_guarda_igual(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP caído'));

        $this->reservar();

        $this->assertSame(1, Reserva::count());
        $this->assertSame(EstadoReserva::Pendiente, Reserva::first()->estado);
    }
}
