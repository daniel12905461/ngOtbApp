<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pago_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pago_id')->constrained('pagos')->onDelete('cascade');
            $table->string('tipo');
            $table->foreignId('multa_id')->nullable()->constrained('multas')->onDelete('set null');
            $table->foreignId('cargo_agua_id')->nullable()->constrained('cargos_agua')->onDelete('set null');
            $table->foreignId('accion_id')->nullable()->constrained('acciones_agua')->onDelete('set null');
            $table->string('periodo')->nullable();
            $table->string('concepto')->nullable();
            $table->decimal('monto', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pago_detalles');
    }
};