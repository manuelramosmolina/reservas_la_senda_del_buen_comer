<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Confirmación del correo: sin confirmar se puede entrar, pero no reservar. */
class EmailVerificacionTest extends TestCase
{
    use RefreshDatabase;

    private function datosRegistro(): array
    {
        return [
            'name' => 'Lucía Prueba',
            'email' => 'lucia@example.com',
            'password' => 'Secreto123!',
            'password_confirmation' => 'Secreto123!',
            'acepto_privacidad' => '1',
        ];
    }

    private function enlace(User $usuario, ?string $hash = null, int $minutos = 60): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes($minutos), [
            'id' => $usuario->id,
            'hash' => $hash ?? sha1($usuario->getEmailForVerification()),
        ]);
    }

    public function test_al_registrarse_se_envia_el_email_de_confirmacion(): void
    {
        Notification::fake();

        $this->post('/registro', $this->datosRegistro())
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('exito');

        $usuario = User::where('email', 'lucia@example.com')->first();
        $this->assertFalse($usuario->hasVerifiedEmail());
        Notification::assertSentTo($usuario, VerifyEmail::class);
    }

    public function test_sin_confirmar_puede_entrar_pero_no_reservar(): void
    {
        $usuario = User::factory()->unverified()->create(['rol' => 'cliente']);

        $this->actingAs($usuario)->get('/mis-reservas')
            ->assertOk()
            ->assertSee('Confirma tu correo para poder reservar');

        $this->actingAs($usuario)->get('/reservas/nueva')->assertRedirect(route('verification.notice'));
        $this->actingAs($usuario)->post('/reservas', [])->assertRedirect(route('verification.notice'));
        $this->assertDatabaseCount('reservas', 0);
    }

    public function test_la_pantalla_revisa_tu_correo_muestra_el_correo_y_el_boton_de_reenviar(): void
    {
        $usuario = User::factory()->unverified()->create(['email' => 'ana@example.com']);

        $this->actingAs($usuario)->get('/email/verificar')
            ->assertOk()
            ->assertSee('Revisa tu correo')
            ->assertSee('ana@example.com')
            ->assertSee('Reenviar el email');
    }

    public function test_el_enlace_del_email_confirma_el_correo(): void
    {
        $usuario = User::factory()->unverified()->create(['rol' => 'cliente']);

        $this->actingAs($usuario)->get($this->enlace($usuario))
            ->assertRedirect(route('cliente.reservas.create'))
            ->assertSessionHas('exito');

        $this->assertTrue($usuario->fresh()->hasVerifiedEmail());
        $this->actingAs($usuario->fresh())->get('/reservas/nueva')->assertOk();
    }

    public function test_un_enlace_manipulado_o_caducado_no_confirma(): void
    {
        $usuario = User::factory()->unverified()->create();

        $this->actingAs($usuario)->get($this->enlace($usuario, sha1('otro@example.com')))->assertForbidden();
        $this->actingAs($usuario)->get($this->enlace($usuario).'x')->assertForbidden();
        $this->actingAs($usuario)->get($this->enlace($usuario, null, -1))->assertForbidden();

        $this->assertFalse($usuario->fresh()->hasVerifiedEmail());
    }

    public function test_no_se_puede_confirmar_el_correo_de_otro_usuario(): void
    {
        $victima = User::factory()->unverified()->create();
        $atacante = User::factory()->unverified()->create();

        $this->actingAs($atacante)->get($this->enlace($victima))->assertForbidden();

        $this->assertFalse($victima->fresh()->hasVerifiedEmail());
    }

    public function test_se_puede_reenviar_el_email(): void
    {
        Notification::fake();
        $usuario = User::factory()->unverified()->create();

        $this->actingAs($usuario)->from('/email/verificar')
            ->post('/email/reenviar')
            ->assertRedirect('/email/verificar')
            ->assertSessionHas('exito');

        Notification::assertSentTo($usuario, VerifyEmail::class);
    }

    public function test_quien_ya_confirmo_no_ve_el_aviso(): void
    {
        $usuario = User::factory()->create(['rol' => 'cliente']);

        $this->actingAs($usuario)->get('/email/verificar')->assertRedirect(route('panel'));
        $this->actingAs($usuario)->get('/mis-reservas')->assertDontSee('Confirma tu correo para poder reservar');
    }

    public function test_cambiar_el_correo_en_el_perfil_obliga_a_confirmarlo_de_nuevo(): void
    {
        Notification::fake();
        $usuario = User::factory()->create(['rol' => 'cliente', 'name' => 'Ana']);

        $this->actingAs($usuario)
            ->put('/perfil', ['name' => 'Ana', 'email' => 'nuevo@example.com'])
            ->assertSessionHas('exito');

        $this->assertFalse($usuario->fresh()->hasVerifiedEmail());
        Notification::assertSentTo($usuario, VerifyEmail::class);
    }

    public function test_el_email_de_confirmacion_esta_en_espanol(): void
    {
        $usuario = User::factory()->unverified()->create(['name' => 'Ana López']);

        $email = (new VerifyEmail)->toMail($usuario);

        $this->assertSame('Confirma tu correo · '.config('restaurante.nombre'), $email->subject);
        $this->assertSame('Hola, Ana:', $email->greeting);
        $this->assertSame('Confirmar mi correo', $email->actionText);
    }

    public function test_si_falla_el_correo_la_cuenta_se_crea_igual(): void
    {
        Notification::shouldReceive('send')->andThrow(new \RuntimeException('SMTP caído'));

        $this->post('/registro', $this->datosRegistro())
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['email' => 'lucia@example.com']);
        $this->assertAuthenticated();
    }

    public function test_al_administrador_no_se_le_pide_confirmar_el_correo(): void
    {
        $admin = User::factory()->unverified()->create(['rol' => 'admin']);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertDontSee('Confirma tu correo para poder reservar');
    }
}
