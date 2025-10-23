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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('id_usuarios');
            $table->unsignedBigInteger('id_Producto');
            $table->string('fecha_y_hora');
            $table->string('estado_de_pedido_pendiente_en_preparacion_enviado_entrega');
            $table->string('total');
            $table->string('metodo_de_pago');
            $table->foreign('id_Producto')->references('id')->on('Producto');
            $table->foreign('id_usuarios')->references('id')->on('usuarios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
