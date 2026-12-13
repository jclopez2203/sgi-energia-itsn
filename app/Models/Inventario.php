<?php
// En App/Models/Inventario.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;

    protected $fillable = [
        'lugar',
        'sub_area', 
        'uso_energia',
        'equipo',
        'caracteristica',
        'unidad_energia',
        'tipo_energia',
        'cantidad',
        'total_energia',
        'uso_diario',
        'consumo_mensual',
        'actividad',
        'prioridad',
        'usuario_beneficiado',
        'responsable',
        'notas'
    ];

    // Casts para asegurar tipos de datos correctos
    protected $casts = [
        'cantidad' => 'integer',
        'total_energia' => 'decimal:4',
        'uso_diario' => 'decimal:4',
        'consumo_mensual' => 'decimal:4',
    ];
}