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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('id_restaurante');
            $table->unsignedBigInteger('id_pedidos');
            $table->string('tipo_de_oferta_actualizacion_de_pedido');
            $table->string('mensaje');
            $table->string('estado_leido_y_no_leido');
            $table->string('fecha');
            $table->foreign('id_pedidos')->references('id')->on('pedidos');
            $table->foreign('id_restaurante')->references('id')->on('restaurante');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
