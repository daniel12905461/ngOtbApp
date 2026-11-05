<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('multas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('socio_id')->constrained('socios')->onDelete('cascade');
            $table->foreignId('accion_id')->nullable()->constrained('acciones_agua')->onDelete('set null');
            $table->foreignId('gestion_id')->constrained('gestiones')->onDelete('cascade');
            $table->foreignId('tipo_multa_id')->constrained('tipos_multa')->onDelete('cascade');
            $table->foreignId('actividad_id')->nullable()->constrained('actividades')->onDelete('set null');
            $table->decimal('monto', 10, 2);
            $table->date('fecha');
            $table->string('estado')->default('pendiente');
            $table->text('observacion')->nullable();
            $table->text('motivo_anulacion')->nullable();
            $table->date('fecha_anulacion')->nullable();
            $table->foreignId('anulada_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('multas');
    }
};