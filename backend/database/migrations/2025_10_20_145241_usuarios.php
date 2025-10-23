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
            $table->id();
            $table->timestamps();
          #  $table->unsignedBigInteger('id_restaurante');
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono');
            $table->string('contraseña');
            $table->string('direccion');
            $table->string('metodos_de_pago');
           # $table->foreign('id_restaurante')->references('id')->on('restaurante');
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
