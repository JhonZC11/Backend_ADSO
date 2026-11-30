<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Encabezado: una liquidación por operario y período
        Schema::create('liquidaciones_nomina', function (Blueprint $table) {
            $table->id();

            // Se guarda una "foto" del operario: si luego se edita o elimina, el historial no cambia
            $table->unsignedBigInteger('operario_id');
            $table->string('operario_identificacion')->nullable();
            $table->string('operario_nombre');

            $table->date('fecha_inicio');
            $table->date('fecha_fin');

            $table->unsignedInteger('total_procesos');
            $table->decimal('total_kg_procesados', 14, 2);
            $table->decimal('total_kg_resultantes', 14, 2);

            $table->decimal('valor_devengado', 14, 2);   // suma de costo_total_proceso
            $table->decimal('ajuste', 14, 2)->default(0); // bonificación (+) o descuento/anticipo (-)
            $table->string('concepto_ajuste')->nullable();
            $table->decimal('neto_pagar', 14, 2);         // devengado + ajuste

            $table->string('estado', 10)->default('liquidada'); // liquidada | pagada
            $table->date('fecha_pago')->nullable();
            $table->string('medio_pago', 50)->nullable();
            $table->text('notas')->nullable();

            $table->timestamps();

            $table->index(['operario_id', 'fecha_inicio', 'fecha_fin']);
            $table->index('estado');
        });

        // Detalle: los procesos que paga cada liquidación.
        // proceso_id es ÚNICO: un proceso solo puede pagarse una vez, lo garantiza la base de datos.
        Schema::create('liquidacion_nomina_procesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('liquidacion_id')
                ->constrained('liquidaciones_nomina')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('proceso_id')->unique();
            $table->date('fecha_proceso');
            $table->decimal('kg_procesados', 14, 2);
            $table->decimal('kg_resultantes', 14, 2);
            $table->decimal('valor', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liquidacion_nomina_procesos');
        Schema::dropIfExists('liquidaciones_nomina');
    }
};
