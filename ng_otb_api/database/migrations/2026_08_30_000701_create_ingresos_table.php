<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingresos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gestion_id')->constrained('gestiones')->onDelete('cascade');
            $table->foreignId('categoria_ingreso_id')->constrained('categorias_ingreso')->onDelete('cascade');
            $table->foreignId('socio_id')->nullable()->constrained('socios')->onDelete('set null');
            $table->foreignId('pago_id')->nullable()->unique()->constrained('pagos')->onDelete('set null');
            $table->string('origen');
            $table->string('concepto');
            $table->date('fecha');
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago');
            $table->string('numero_comprobante')->unique();
            $table->string('estado')->default('registrado');
            $table->text('observacion')->nullable();
            $table->text('motivo_anulacion')->nullable();
            $table->date('fecha_anulacion')->nullable();
            $table->foreignId('anulado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingresos');
    }
};