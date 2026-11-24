<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mecanicos', function (Blueprint $table) {
            $table->id('MecanicoID');
            $table->foreignId('UsuarioID')->unique()->constrained('usuarios', 'UsuarioID');
            $table->string('NumeroCertificacion', 100)->unique();
            $table->string('InstitucionCertificadora', 150)->nullable();
            $table->date('FechaVencimiento')->nullable();
            $table->enum('Estado', ['activo', 'inactivo', 'suspendido'])->default('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mecanicos');
    }
};
