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
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->string('motivo');
            $table->string('n_factura')->nullable();
            $table->dateTime('fecha_actual');

            $table->unsignedBigInteger('proveedor')->nullable();
            $table->string('nombre_proveedor')->nullable();

            $table->dateTime('fecha_factura')->nullable();

            $table->unsignedBigInteger('id_item')->nullable();
            $table->text('descripcion_item')->nullable();

            $table->decimal('cantidad_kg', 10, 2)->default(0);
            $table->decimal('valor_unitario', 10, 2)->default(0);
            $table->decimal('valor_total', 10, 2)->default(0);

            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
