<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meta_energeticas', function (Blueprint $table) {
            $table->id();
            
            // Clasificación
            $table->integer('anio')->default(2025); // Año de la meta (2025, 2026...)
            $table->string('area_proceso'); // Lugar o proceso afectado
            $table->string('tipo_accion'); // Tecnológica, Gestión, Mantenimiento, etc.
            
            // Descripción
            $table->string('titulo_accion');
            $table->text('descripcion_detallada')->nullable();
            
            // Energético
            $table->string('fuente_energia')->default('Eléctrica'); // Eléctrica, Gas, Diesel...
            $table->decimal('consumo_actual_kwh', 12, 2)->nullable(); // Línea base
            $table->decimal('ahorro_estimado_kwh', 12, 2)->default(0); // Meta de ahorro
            $table->decimal('porcentaje_ahorro', 5, 2)->nullable(); // % estimado
            
            // Financiero
            $table->decimal('inversion_requerida', 15, 2)->default(0); // Costo
            $table->decimal('ahorro_economico_estimado', 15, 2)->default(0); // $ ahorrado anual
            $table->decimal('retorno_inversion_anios', 5, 2)->nullable(); // ROI
            
            // Gestión
            $table->string('responsable');
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin_estimada')->nullable();
            
            // Estado: Pendiente, En Proceso, Completado, Retrasado
            $table->enum('estado', ['pendiente', 'en_proceso', 'completado', 'cancelado'])->default('pendiente');
            $table->integer('avance_porcentaje')->default(0); // Barra de progreso 0-100%
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('meta_energeticas');
    }
};