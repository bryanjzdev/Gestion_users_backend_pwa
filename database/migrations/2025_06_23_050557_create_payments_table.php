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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id(); // hice
            $table->foreignId('id_usuario')->constrained('usuarios'); // id_usuario comienza si los usuarios
            $table->foreignId('id_membresia')->constrained('membresias'); // bigint membership_id y membresías
            $table->foreignId('id_clase')->nullable()->constrained('clases'); // id_clase bigint no clases
            $table->decimal('monto', 8, 2); // monto decimal si
            $table->date('fecha'); // fecha date si
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};