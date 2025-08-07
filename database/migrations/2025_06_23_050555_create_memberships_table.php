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
        Schema::create('membresias', function (Blueprint $table) {
            $table->id(); // hice
            $table->foreignId('id_usuario')->constrained('usuarios'); // id_usuario comienza si los usuarios
            $table->integer('clases_adquiridas'); // clases_adquiridas integer si
            $table->integer('clases_disponibles'); // clases_disponibles integer si
            $table->integer('clases_ocupadas'); // clases_ocupadas integer si
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membresias');
    }
};