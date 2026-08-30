<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reunion_controles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reunion_id')->constrained('reuniones')->onDelete('cascade');
            $table->unsignedInteger('numero_control');
            $table->dateTime('fecha_hora');
            $table->timestamps();

            $table->unique(['reunion_id', 'numero_control']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reunion_controles');
    }
};
