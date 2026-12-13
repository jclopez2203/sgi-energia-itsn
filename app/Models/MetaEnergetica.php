<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetaEnergetica extends Model
{
    use HasFactory;

    protected $table = 'metas_energeticas';

    protected $fillable = [
        'anio',
        'uso_energia',
        'control_operacional',
        'cumple_si',
        'evidencia',
        'cumple_no',
        'accion_descripcion',
        'fecha_cumplimiento',
        'responsable_id',
        'frecuencia_control',
        'responsable_control_id'
    ];

    // Relación con el Usuario Responsable de la Acción
    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    // Relación con el Usuario Responsable del Control
    public function responsableControl()
    {
        return $this->belongsTo(User::class, 'responsable_control_id');
    }
}