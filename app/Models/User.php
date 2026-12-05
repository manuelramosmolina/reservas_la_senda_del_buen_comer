<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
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
