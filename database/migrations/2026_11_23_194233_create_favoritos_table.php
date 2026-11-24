<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id('FavoritoID');
            $table->foreignId('UsuarioID')->constrained('usuarios', 'UsuarioID');
            $table->foreignId('VehiculoID')->constrained('vehiculos', 'VehiculoID');
            $table->dateTime('Fecha')->useCurrent();

            $table->unique(['UsuarioID', 'VehiculoID'], 'UQ_Favoritos_Usuario_Vehiculo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
