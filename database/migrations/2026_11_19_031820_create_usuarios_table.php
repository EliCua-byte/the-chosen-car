<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('UsuarioID');
            $table->foreignId('RolID')->constrained('roles', 'RolID');
            $table->string('Nombre', 80);
            $table->string('Apellidos', 100);
            $table->string('Correo', 150)->unique();
            $table->string('PasswordHash', 255);
            $table->string('Telefono', 20)->nullable();
            $table->dateTime('FechaRegistro')->useCurrent();
            $table->enum('Estado', ['activo', 'inactivo', 'bloqueado'])->default('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
