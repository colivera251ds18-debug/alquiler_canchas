<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alquiler_id')->unique()
                ->constrained('alquileres')->restrictOnDelete();
            $table->decimal('monto', 8, 2);
            $table->enum('metodo', ['efectivo', 'yape', 'tarjeta']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
