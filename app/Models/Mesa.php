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
}
