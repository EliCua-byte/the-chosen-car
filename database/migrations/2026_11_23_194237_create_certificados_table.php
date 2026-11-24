<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificados', function (Blueprint $table) {
            $table->id('CertificadoID');
            $table->foreignId('InspeccionID')->unique()->constrained('inspecciones', 'InspeccionID');
            $table->string('Codigo', 100)->unique();
            $table->dateTime('FechaEmision')->useCurrent();
            $table->date('FechaVencimiento')->nullable();
            $table->string('DocumentoURL', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};
