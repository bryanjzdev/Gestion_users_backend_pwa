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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id(); // hice
            $table->foreignId('id_clase')->constrained('clases'); // id_clase bigint si clases
            $table->foreignId('id_usuario')->constrained('usuarios'); // id_usuario comienza si los usuarios
            $table->foreignId('id_profesor')->constrained('usuarios'); // id_profesor bigint si usuarios
            $table->foreignId('id_membresia')->nullable()->constrained('membresias'); // id de membresía bigint no
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};