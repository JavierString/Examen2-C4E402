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
    Schema::create('salidas', function (Blueprint $table) {
        $table->id();
        // Composición: la salida no existe sin su tour (1 obligatorio, y se borra en cascada)
        $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
        // Guía 0..1: opcional
        $table->foreignId('guia_id')->nullable()->constrained('guias')->nullOnDelete();
        $table->dateTime('fecha');
        $table->unsignedInteger('cupos_disponibles');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
