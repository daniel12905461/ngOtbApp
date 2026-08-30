<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('multas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('reunion_id')->nullable()->constrained('reunions')->onDelete('set null');
            $table->foreignId('asistencia_id')->nullable()->constrained('asistencias')->onDelete('set null');
            $table->decimal('monto', 8, 2)->default(0);
            $table->string('motivo')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('multas');
    }
};
