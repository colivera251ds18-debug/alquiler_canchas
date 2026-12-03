<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alquileres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained()->restrictOnDelete();
            $table->foreignId('cancha_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->dateTime('inicio');
            $table->dateTime('fin');
            $table->decimal('total', 8, 2);
            $table->enum('estado', ['pendiente', 'pagado', 'cancelado'])
                ->default('pendiente');
            $table->timestamps();

            $table->index(['cancha_id', 'inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alquileres');
    }
};
