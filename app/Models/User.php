<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/** El usuario debe confirmar su correo (email con enlace firmado) antes de poder reservar. */
class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'telefono',
        'idioma',
        'privacidad_aceptada_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'privacidad_aceptada_at' => 'datetime',
        ];
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    /** Idioma en el que se le envían los emails (Laravel lo usa al enviar correos y notificaciones). */
    public function preferredLocale(): string
    {
        return $this->idioma ?: config('app.locale');
    }

    /**
     * Envía el email para confirmar el correo. Si el envío falla (SMTP caído, credenciales mal puestas...),
     * no rompe el registro: se apunta en el log y el usuario puede pedir que se reenvíe.
     */
    public function enviarVerificacion(): bool
    {
        try {
            $this->sendEmailVerificationNotification();

            return true;
        } catch (Throwable $excepcion) {
            Log::warning("No se pudo enviar el email de verificación al usuario {$this->id}: {$excepcion->getMessage()}");

            return false;
        }
    }

    /** Primera palabra del nombre, para la cabecera: «Francisco Javier López» → «Francisco». */
    public function nombrePila(): string
    {
        return Str::before(trim($this->name), ' ');
    }

    /** Inicial del nombre en mayúscula, para el círculo de la cabecera. */
    public function inicial(): string
    {
        return mb_strtoupper(mb_substr($this->nombrePila(), 0, 1));
    }
}
