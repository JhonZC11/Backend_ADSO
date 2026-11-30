<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiquidacionNominaProceso extends Model
{
    protected $table = 'liquidacion_nomina_procesos';

    protected $fillable = [
        'liquidacion_id',
        'proceso_id',
        'fecha_proceso',
        'kg_procesados',
        'kg_resultantes',
        'valor',
    ];

    protected $casts = [
        'fecha_proceso'  => 'date:Y-m-d',
        'kg_procesados'  => 'float',
        'kg_resultantes' => 'float',
        'valor'          => 'float',
    ];
}
