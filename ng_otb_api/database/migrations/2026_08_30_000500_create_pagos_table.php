<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios')->onDelete('cascade');
            $table->foreignId('gestion_id')->constrained('gestiones')->onDelete('cascade');
            $table->date('fecha');
            $table->decimal('monto_total', 10, 2);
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
        Schema::dropIfExists('pagos');
    }
};