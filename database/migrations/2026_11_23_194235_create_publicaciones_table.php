<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publicaciones', function (Blueprint $table) {
            $table->id('PublicacionID');
            $table->foreignId('VehiculoID')->constrained('vehiculos', 'VehiculoID');
            $table->string('Titulo', 150);
            $table->text('Descripcion')->nullable();
            $table->decimal('PrecioPublicado', 12, 2);
            $table->dateTime('FechaPublicacion')->useCurrent();
            $table->enum('Estado', ['borrador', 'activa', 'pausada', 'vendida'])->default('borrador');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publicaciones');
    }
};
