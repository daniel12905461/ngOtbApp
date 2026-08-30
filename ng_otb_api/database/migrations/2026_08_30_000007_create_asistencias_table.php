<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reunion_control_id')->constrained('reunion_controles')->onDelete('cascade');
            $table->foreignId('socio_id')->constrained('socios')->onDelete('cascade');
            $table->string('estado');
            $table->dateTime('fecha_hora')->nullable();
            $table->unsignedInteger('minutos_retraso')->default(0);
            $table->text('observacion')->nullable();
            $table->timestamps();

            $table->unique(['reunion_control_id', 'socio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
