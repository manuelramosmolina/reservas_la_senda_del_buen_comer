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

    /** El cliente puede cancelarla si sigue activa y no es de un día pasado. */
    public function esCancelable(): bool
    {
        return $this->estado->ocupaMesa() && $this->fecha->gte(today());
    }
}
