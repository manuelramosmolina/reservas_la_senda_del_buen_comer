<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mesa extends Model
{
    protected $fillable = ['nombre', 'zona', 'capacidad', 'activa'];

    protected $casts = [
        'activa' => 'boolean',
        'capacidad' => 'integer',
    ];

    public function reservas(): BelongsToMany
    {
        return $this->belongsToMany(Reserva::class, 'mesa_reserva');
    }

    /** Reservas pendientes o confirmadas de hoy en adelante que usan esta mesa. */
    public function reservasFuturasActivas(): BelongsToMany
    {
        return $this->reservas()
            ->whereIn('estado', \App\Enums\EstadoReserva::ocupantes())
            ->whereDate('fecha', '>=', today()->toDateString());
    }
}
