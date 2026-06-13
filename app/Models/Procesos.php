<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procesos extends Model
{
    protected $table = 'procesos';

    protected $fillable = [
        'fecha_proceso',
        'identificacion_operario',
        'producto_procesar',
        'producto_procesado',
        'kg_procesar',
        'costo_kg',
        'porcentaje_merma',
        'kg_resultado',
        'costo_total_proceso',
        'notas',
    ];

    protected $casts = [
        'fecha_proceso'            => 'date:Y-m-d',

        'identificacion_operario'  => 'string',
        'producto_procesar'        => 'string',
        'producto_procesado'       => 'string',

        'kg_procesar'              => 'float',
        'costo_kg'                 => 'float',
        'porcentaje_merma'         => 'float',
        'kg_resultado'             => 'float',
        'costo_total_proceso'      => 'float',
    ];
}
