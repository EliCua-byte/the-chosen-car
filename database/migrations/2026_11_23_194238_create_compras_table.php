<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id('CompraID');
            $table->foreignId('PublicacionID')->constrained('publicaciones', 'PublicacionID');
            $table->foreignId('CompradorID')->constrained('usuarios', 'UsuarioID');
            $table->dateTime('FechaCompra')->useCurrent();
            $table->decimal('PrecioFinal', 12, 2);
            $table->enum('Estado', ['pendiente', 'confirmada', 'cancelada', 'completada'])->default('pendiente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
