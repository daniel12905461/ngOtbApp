<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reunions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asistencia_configuracion_id')->constrained('asistencia_configuracions')->onDelete('cascade');
            $table->string('titulo');
            $table->dateTime('fecha')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reunions');
    }
};
