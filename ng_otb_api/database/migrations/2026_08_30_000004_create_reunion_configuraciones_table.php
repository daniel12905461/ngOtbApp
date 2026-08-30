<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reunion_configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedInteger('cantidad_controles');
            $table->unsignedInteger('tiempo_tolerancia')->default(0); // minutos
            $table->decimal('multa_retraso', 10, 2)->default(0);
            $table->unsignedInteger('tiempo_tolerancia_retraso')->default(0);
            $table->decimal('multa_inasistencia', 10, 2)->default(0);
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reunion_configuraciones');
    }
};
