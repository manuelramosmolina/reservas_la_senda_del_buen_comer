<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('fecha');
            $table->string('turno', 10);          // comida | cena
            $table->string('hora', 5);            // HH:MM
            $table->unsignedTinyInteger('comensales');
            $table->string('zona', 10);           // zona solicitada
            $table->string('estado', 12)->default('pendiente');
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['fecha', 'turno', 'estado']);
        });

        // Una reserva puede ocupar varias mesas (grupos grandes) -> N:M
        Schema::create('mesa_reserva', function (Blueprint $table) {
            $table->foreignId('reserva_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mesa_id')->constrained()->cascadeOnDelete();
            $table->primary(['reserva_id', 'mesa_id']);
        });

        Schema::create('dias_bloqueados', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->string('motivo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dias_bloqueados');
        Schema::dropIfExists('mesa_reserva');
        Schema::dropIfExists('reservas');
    }
};
