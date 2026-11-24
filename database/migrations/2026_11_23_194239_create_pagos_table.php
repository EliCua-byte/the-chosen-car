<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id('PagoID');
            $table->foreignId('CompraID')->constrained('compras', 'CompraID');
            $table->decimal('Monto', 12, 2);
            $table->enum('Metodo', ['transferencia', 'tarjeta', 'efectivo'])->nullable();
            $table->string('Referencia', 150)->nullable();
            $table->dateTime('FechaPago')->useCurrent();
            $table->enum('Estado', ['pendiente', 'aprobado', 'rechazado', 'reembolsado'])->default('pendiente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
