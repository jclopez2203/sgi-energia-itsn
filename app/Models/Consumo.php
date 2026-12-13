<?php
// Path: app/Models/Consumo.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consumo extends Model
{
    use HasFactory;

    protected $table = 'consumos_energeticos';

    protected $fillable = [
        'fecha_registro',
        'kwh_consumidos',
        'costo',
        'area_id',
        // otros campos relevantes
    ];

    // Ejemplo de relación
    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}