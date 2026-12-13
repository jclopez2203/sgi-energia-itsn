<?php
// Path: database/migrations/2023_10_01_000000_create_linea_base_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('datos_historicos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('demanda', 10, 2);
            $table->integer('periodo');
            $table->timestamps();
        });

        Schema::create('demanda_futura_temp', function (Blueprint $table) {
            $table->id();
            $table->integer('periodo')->nullable();
            $table->date('fecha')->nullable();
            $table->decimal('demanda', 15, 2)->nullable();
            $table->integer('mes')->nullable();
            $table->timestamp('ingresado_en')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('demanda_futura_temp');
        Schema::dropIfExists('datos_historicos');
    }
};
