<?php

namespace Database\Seeders;

use App\Models\Mesa;
use Illuminate\Database\Seeder;

class MesaSeeder extends Seeder
{
    /** Distribución inventada; ajustar a la sala real. [zona => [capacidad => cantidad]] */
    private array $distribucion = [
        'interior' => [2 => 4, 4 => 4, 6 => 2],
        'terraza' => [2 => 3, 4 => 4, 6 => 2],
    ];

    public function run(): void
    {
        foreach ($this->distribucion as $zona => $porCapacidad) {
            $prefijo = strtoupper(substr($zona, 0, 1)); // I / T
            $n = 1;
            foreach ($porCapacidad as $capacidad => $cantidad) {
                for ($i = 0; $i < $cantidad; $i++) {
                    Mesa::updateOrCreate(
                        ['nombre' => "{$prefijo}-{$n}"],
                        ['zona' => $zona, 'capacidad' => $capacidad, 'activa' => true]
                    );
                    $n++;
                }
            }
        }
    }
}
