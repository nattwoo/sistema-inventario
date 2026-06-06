<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('equipos', function (Blueprint $table) {
        $table->id('id_equipo'); // Clave Primaria
        $table->string('tipo_equipo'); // Ej. Laptop
        $table->string('num_serie')->unique(); // Identificador único
        $table->string('marca');
        $table->string('modelo');
        $table->text('caracteristicas'); // RAM, Procesador, etc.
        $table->string('estado'); // Ej. Disponible, En mantenimiento
        
        // Relación con Ubicaciones
        $table->unsignedBigInteger('ubicacion_id');
        $table->foreign('ubicacion_id')->references('id_ubicacion')->on('ubicacions')->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
