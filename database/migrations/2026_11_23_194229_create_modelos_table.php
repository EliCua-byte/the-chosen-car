<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modelos', function (Blueprint $table) {
            $table->id('ModeloID');
            $table->foreignId('MarcaID')->constrained('marcas', 'MarcaID');
            $table->string('Nombre', 100);

            $table->unique(['MarcaID', 'Nombre'], 'UQ_Modelos_Marca_Nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modelos');
    }
};
