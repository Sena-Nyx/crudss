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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id('id_venta'); // Primary Key
            $table->unsignedBigInteger('id_empleado'); // FK empleados
            $table->unsignedBigInteger('id_producto'); // FK productos
            $table->dateTime('fecha');
            $table->integer('cantidad');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();

            // Relaciones
            $table->foreign('id_empleado')
                    ->references('id')
                    ->on('empleados')
                    ->onDelete('cascade');

            $table->foreign('id_producto')
                    ->references('id')
                    ->on('productos')
                    ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
