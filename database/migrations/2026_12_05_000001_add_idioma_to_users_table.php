<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Idioma preferido del usuario (es / en): con él se le envían los emails. */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('idioma', 2)->default('es')->after('telefono');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('idioma');
        });
    }
};
