<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargos_agua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lectura_id')->constrained('lecturas_agua')->onDelete('cascade');
            $table->foreignId('accion_id')->constrained('acciones_agua')->onDelete('cascade');
            $table->foreignId('socio_id')->constrained('socios')->onDelete('cascade');
            $table->foreignId('gestion_id')->constrained('gestiones')->onDelete('cascade');
            $table->foreignId('tarifa_agua_id')->constrained('tarifas_agua')->onDelete('cascade');
            $table->string('periodo');
            $table->decimal('consumo', 10, 2);
            $table->decimal('precio_m3_aplicado', 10, 2);
            $table->decimal('monto', 10, 2);
            $table->string('estado')->default('pendiente');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->text('observacion')->nullable();
            $table->text('motivo_anulacion')->nullable();
            $table->date('fecha_anulacion')->nullable();
            $table->foreignId('anulada_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargos_agua');
    }
};