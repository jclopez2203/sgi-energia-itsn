<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar que la tabla existe antes de modificarla
        if (!Schema::hasTable('inventarios')) {
            return;
        }

        Schema::table('inventarios', function (Blueprint $table) {
            // Solo modificar columnas si existen
            if (Schema::hasColumn('inventarios', 'lugar')) {
                $table->string('lugar', 1000)->change();
            }
            
            if (Schema::hasColumn('inventarios', 'sub_area')) {
                $table->string('sub_area', 1000)->nullable()->change();
            }
            
            if (Schema::hasColumn('inventarios', 'equipo')) {
                $table->string('equipo', 2000)->change();
            }
            
            if (Schema::hasColumn('inventarios', 'caracteristica')) {
                $table->string('caracteristica', 1000)->nullable()->change();
            }
            
            if (Schema::hasColumn('inventarios', 'notas')) {
                $table->text('notas')->nullable()->change();
            }

            // Agregar columnas faltantes
            $columnsToAdd = [
                'unidad_energia' => ['string', 100],
                'tipo_energia' => ['string', 100],
                'total_energia' => ['decimal', [15, 4]],
                'uso_diario' => ['decimal', [15, 4]],
                'consumo_mensual' => ['decimal', [15, 4]],
                'actividad' => ['string', 500],
            ];

            foreach ($columnsToAdd as $column => $type) {
                if (!Schema::hasColumn('inventarios', $column)) {
                    if ($type[0] === 'string') {
                        $table->string($column, $type[1])->nullable();
                    } elseif ($type[0] === 'decimal') {
                        $table->decimal($column, $type[1][0], $type[1][1])->nullable();
                    }
                }
            }

            // Agregar prioridad si no existe
            if (!Schema::hasColumn('inventarios', 'prioridad')) {
                $table->enum('prioridad', ['no_requerida', 'complementaria', 'indispensable'])
                      ->default('complementaria');
            }
        });
    }

    public function down(): void
    {
        // No hacer nada en el down para evitar problemas
    }
};