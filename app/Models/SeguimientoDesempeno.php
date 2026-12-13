<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeguimientoDesempeno extends Model
{
    use HasFactory;

    protected $table = 'seguimiento_desempeno';

    protected $fillable = [
        'anio',
        'mes',
        'tipo_energia',
        'unidad',
        'precio_unitario',
        'consumo_real',
        'costo_real',
        'lben_consumo',
        'lben_costo'
    ];
    
    // Helper para obtener nombre del mes
    public function getMesNombreAttribute()
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto', 
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        return $meses[$this->mes] ?? 'Desconocido';
    }
}