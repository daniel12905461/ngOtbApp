<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('asistencia_configuracion_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asistencia_configuracion_id')->constrained('asistencia_configuracions')->onDelete('cascade');
            $table->string('nombre');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('asistencia_configuracion_controls');
    }
};
