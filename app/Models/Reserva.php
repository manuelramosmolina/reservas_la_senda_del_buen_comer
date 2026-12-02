<?php

namespace App\Models;

use App\Enums\EstadoReserva;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reserva extends Model
{
    protected $fillable = [
        'user_id', 'fecha', 'turno', 'hora', 'comensales', 'zona', 'estado', 'notas',
    ];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
        'comensales' => 'integer',
        'estado' => EstadoReserva::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mesas(): BelongsToMany
    {
        return $this->belongsToMany(Mesa::class, 'mesa_reserva');
    }

    /** Fecha y hora de la reserva juntas. */
    public function momento(): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($this->fecha->format('Y-m-d').' '.$this->hora);
    }

    /** El cliente puede cancelarla online si sigue activa y faltan al menos X horas. */
    public function esCancelable(): bool
    {
        $limite = $this->momento()->subHours(config('restaurante.horas_minimas_cancelacion'));

        return $this->estado->ocupaMesa() && now()->lt($limite);
    }

    /** Es de un día anterior a hoy: ya solo se puede marcar como "no presentado". */
    public function esDeUnDiaPasado(): bool
    {
        return $this->fecha->lt(today());
    }

    /** El admin puede marcarla como "no presentado" si estaba confirmada y ya pasó la hora. */
    public function puedeMarcarseNoPresentado(): bool
    {
        return $this->estado === EstadoReserva::Confirmada && now()->gte($this->momento());
    }
}
