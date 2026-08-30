<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pago_multas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pago_id')->constrained('pagos')->onDelete('cascade');
            $table->foreignId('multa_id')->constrained('multas')->onDelete('cascade');
            $table->decimal('monto', 10, 2);
            $table->timestamps();

            $table->unique(['pago_id', 'multa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pago_multas');
    }
};
