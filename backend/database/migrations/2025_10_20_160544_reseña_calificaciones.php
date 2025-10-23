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
        Schema::create('reseña_calificaciones', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_restaurante');
            $table->string('calificacion_1_a_5');
            $table->string('comentario');
            $table->foreign('id_usuario')->references('id')->on('usuarios');
            $table->foreign('id_restaurante')->references('id')->on('restaurante');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseña_calificaciones');
    }
};
