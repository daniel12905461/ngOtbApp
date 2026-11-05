<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acciones_agua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarifa_agua_id')->nullable()->constrained('tarifas_agua')->onDelete('set null');
            $table->boolean('estado')->default(true);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acciones_agua');
    }
};