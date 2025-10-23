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
            $table->id('id_usuario')->primary();
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono');
            $table->string('contraseña');
            $table->string('direccion');
            $table->string('metodos_de_pago');
        });

        Schema::create('restaurante', function (Blueprint $table) {
            $table->string('id_del_restaurante')->primary();
            $table->string('direccion');
            $table->string('horario');
            $table->string('califacacion');
            $table->string('logo/imagen');
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->string('id_del_ producto')->primary();
            $table->string('id_del_restaurante');
            $table->string('nombre_del_plato');
            $table->string('descripcion');
            $table->string('precio');
            $table->string('imagen');
            $table->string('disponibilidad');
        });
        
        Schema::create('pedidos', function (Blueprint $table) {
            $table->string('id_de_pedidos')->primary();
            $table->string('id_del_usuario');
            $table->string('id_del_restaurante');
            $table->string('fecha_y_hora');
            $table->string('estado_de_pedido_pendiente_en_preparacion_enviado_entrega');
            $table->string('total');
            $table->string('metodo_de_pago');
        });
        
        Schema::create('repartidores', function (Blueprint $table) {
            $table->string('id_del_detalle')->primary();
            $table->string('nombre');
            $table->string('telefono');
            $table->string('estado_disponible_en_el_reparto');
            $table->string('ubicacion_gps_en_tiempo_real');
           
        });

        Schema::create('detalle_del_producto', function (Blueprint $table) {
            $table->string('id_del_detalle')->primary();
            $table->string('id_del_precio');
            $table->string('id_del_producto');
            $table->string('cantidad');
            $table->string('precio_unitario');
          
        });

        Schema::create('reseña_calificaciones', function (Blueprint $table) {
            $table->string('id_de_la reseña')->primary();
            $table->string('id_del_usuario');
            $table->string('id_del_restaurante_o_producto');
            $table->string('calificacion_1_a_5');
            $table->string('comentario');
            $table->string('fecha');
        
        });

        Schema::create('notificaciones', function (Blueprint $table) {
            $table->string('id_de_notificacion')->primary();
            $table->string('id_de_usuario');
            $table->string('tipo_de_oferta_actualizacion_de_pedido');
            $table->string('mensaje');
            $table->string('estado_leido_y_no_leido');
            $table->string('fecha');
        
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('restaurante');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('repartidores');
        Schema::dropIfExists('detalle_del_producto');
        Schema::dropIfExists('reseña_calificaciones');
        Schema::dropIfExists('notificaciones');
    }
};
