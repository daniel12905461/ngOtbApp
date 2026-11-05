<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('multa_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('multa_id')->constrained('multas')->onDelete('cascade');
            $table->foreignId('actividad_control_id')->nullable()->constrained('actividad_controles')->onDelete('set null');
            $table->unsignedInteger('minutos_retraso')->default(0);
            $table->decimal('monto', 10, 2);
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('multa_detalles');
    }
};