<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id('VehiculoID');
            $table->foreignId('VendedorID')->constrained('usuarios', 'UsuarioID');
            $table->foreignId('ModeloID')->constrained('modelos', 'ModeloID');
            $table->smallInteger('Anio');
            $table->string('VIN', 17)->nullable()->unique();
            $table->integer('Kilometraje');
            $table->string('Color', 40)->nullable();
            $table->enum('Transmision', ['manual', 'automatica'])->nullable();
            $table->enum('Combustible', ['gasolina', 'diesel', 'hibrido', 'electrico'])->nullable();
            $table->decimal('Precio', 12, 2);
            $table->text('Descripcion')->nullable();
            $table->enum('Estado', [
                'registrado',
                'en_inspeccion',
                'en_reparacion',
                'aprobado',
                'publicado',
                'vendido',
                'rechazado',
            ])->default('registrado');
            $table->dateTime('FechaRegistro')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
