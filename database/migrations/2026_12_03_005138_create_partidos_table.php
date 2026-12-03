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
    Schema::create('partidos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
        $table->foreignId('equipo_local_id')->constrained('equipos')->onDelete('cascade');
        $table->foreignId('equipo_visita_id')->constrained('equipos')->onDelete('cascade');
        $table->date('fecha_partido');
        $table->integer('goles_local')->nullable();
        $table->integer('goles_visita')->nullable();
        $table->string('estado')->default('Programado'); // Programado | Finalizado
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
