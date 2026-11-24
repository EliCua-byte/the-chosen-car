<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspecciones', function (Blueprint $table) {
            $table->id('InspeccionID');
            $table->foreignId('VehiculoID')->constrained('vehiculos', 'VehiculoID');
            $table->foreignId('MecanicoID')->constrained('mecanicos', 'MecanicoID');
            $table->dateTime('Fecha')->useCurrent();
            $table->enum('Resultado', ['aprobado', 'requiere_reparacion', 'rechazado']);
            $table->integer('KilometrajeInspeccion');
            $table->text('Observaciones')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspecciones');
    }
};
