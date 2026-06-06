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
    Schema::create('mantenimientos', function (Blueprint $table) {
        $table->id('id_mantenimiento'); // Clave Primaria
        $table->string('tipo_mantenimiento'); // Preventivo o Correctivo
        $table->text('descripcion_falla');
        $table->text('acciones_realizadas');
        $table->date('fecha_mantenimiento');
        
        // Relación con Equipos
        $table->unsignedBigInteger('id_equipo');
        $table->foreign('id_equipo')->references('id_equipo')->on('equipos')->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
