<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reparaciones', function (Blueprint $table) {
            $table->id('ReparacionID');
            $table->foreignId('InspeccionID')->constrained('inspecciones', 'InspeccionID');
            $table->foreignId('MecanicoID')->constrained('mecanicos', 'MecanicoID');
            $table->text('Descripcion');
            $table->decimal('Costo', 12, 2)->nullable()->default(0.00);
            $table->date('FechaInicio')->nullable();
            $table->date('FechaFin')->nullable();
            $table->enum('Estado', ['pendiente', 'en_proceso', 'completada'])->default('pendiente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reparaciones');
    }
};
