<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * - Cada turno puede tener un barbero (nullable, para no romper los turnos que ya existen).
     * - servicio y estado pasan de enum a string: la lista de valores válidos vive en el modelo
     *   (Turno::SERVICIOS y Turno::ESTADOS) y la controla la validación. Así, agregar un servicio
     *   o el estado "ausente" no obliga a modificar el enum de la base.
     */
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->foreignId('barbero_id')->nullable()->after('cliente_id')->constrained('barberos')->nullOnDelete();
            $table->string('servicio', 30)->change();
            $table->string('estado', 20)->default('pendiente')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('barbero_id');
        });
    }
};
