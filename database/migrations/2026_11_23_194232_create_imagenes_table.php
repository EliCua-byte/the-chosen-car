<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagenes', function (Blueprint $table) {
            $table->id('ImagenID');
            $table->foreignId('VehiculoID')->constrained('vehiculos', 'VehiculoID');
            $table->string('URL', 255);
            $table->enum('Tipo', ['vehiculo', 'reparacion', 'inspeccion'])->nullable();
            $table->string('Descripcion', 255)->nullable();
            $table->dateTime('FechaSubida')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes');
    }
};
