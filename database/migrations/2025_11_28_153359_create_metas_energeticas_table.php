<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('metas_energeticas', function (Blueprint $table) {
            $table->id();
            
            $table->integer('anio'); // Para filtrar por 2025, 2026, etc.
            
            // Columnas del Excel
            $table->string('uso_energia'); // Ej: CLIMATIZACIÓN, TICs
            $table->string('control_operacional'); // Ej: Buenas prácticas
            
            // Estado de cumplimiento (El Excel tiene columna SI y NO)
            // Guardaremos un booleano o enum para saber cual marcar
            $table->boolean('cumple_si')->default(false);
            $table->text('evidencia')->nullable();
            $table->boolean('cumple_no')->default(false);
            
            $table->text('accion_descripcion')->nullable(); // Columna "Acciones"
            
            $table->string('fecha_cumplimiento')->nullable(); // Es texto en excel ("febrero 2025...")
            
            // Relaciones con usuarios del sistema
            $table->unsignedBigInteger('responsable_id')->nullable();
            
            $table->string('frecuencia_control')->nullable(); // Ej: Anual, Permanente
            
            $table->unsignedBigInteger('responsable_control_id')->nullable();
            
            $table->timestamps();

            // Llaves foráneas (opcionales, si se borra un usuario se pone null)
            $table->foreign('responsable_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('responsable_control_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('metas_energeticas');
    }
};