<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('seguimiento_desempeno', function (Blueprint $table) {
            $table->id();
            
            // Identificadores de Tiempo
            $table->integer('anio');           // Ej: 2025
            $table->integer('mes');            // 1=Enero, 2=Febrero...
            
            // Categorización
            $table->string('tipo_energia');    // Ej: "Energía Eléctrica", "Combustible"
            $table->string('unidad');          // Ej: "kW", "Lts"
            
            // Valores Económicos (Precios Unitarios)
            $table->decimal('precio_unitario', 10, 4)->default(0); // Costo por kW o Litro ese mes
            
            // Valores Reales (Lo que realmente se consumió/gastó)
            $table->decimal('consumo_real', 12, 2)->default(0);    // Cantidad consumida
            $table->decimal('costo_real', 12, 2)->default(0);      // Dinero gastado (Puede ser calculado o ingresado)
            
            // Valores de Línea Base (LBEn - El pronóstico/meta)
            // Estos se pueden traer de Winter o ingresar manualmente si se prefiere
            $table->decimal('lben_consumo', 12, 2)->default(0);    // Meta de consumo
            $table->decimal('lben_costo', 12, 2)->default(0);      // Meta de costo
            
            $table->timestamps();

            // Evitar duplicados: Un solo registro por Año-Mes-Tipo
            $table->unique(['anio', 'mes', 'tipo_energia']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('seguimiento_desempeno');
    }
};