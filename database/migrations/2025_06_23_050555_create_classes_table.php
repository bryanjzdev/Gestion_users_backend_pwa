<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clases', function (Blueprint $table) {
            $table->id(); // Eso es grande si
            $table->date('fecha'); // fecha date si
            $table->foreignId('id_profesor')->constrained('usuarios'); // id_profesor bigint si usuarios
            $table->string('tipo'); // tipo de cadena sí
            $table->integer('lugares'); // lugares integer si
            $table->integer('lugares_ocupados')->default(0); // lugares_ocupados integer si
            $table->integer('lugares_disponibles'); // lugares_disponibles integer si
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clases');
    }
};