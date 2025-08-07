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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id(); // hice
            $table->string('nombre'); // cadena de nombre si
            $table->string('correo_electronico')->unique(); // cadena de correo electrónico si
            $table->string('password'); // cadena de contraseña si
            $table->string('rol'); // número de cadena de rol (usaremos string para "admin", "profesor", "miembro")
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};