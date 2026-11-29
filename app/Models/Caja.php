<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table = 'cajas';

    protected $fillable = [
        'fecha',
        'turno',
        'estado',
        'base_inicial',
        'venta_id_desde',
        'venta_id_hasta',
        'abierta_at',
        'cerrada_at',
        'total_ventas',
        'num_ventas',
        'esperado',
        'efectivo_fisico',
        'diferencia',
        'notas',
    ];

    protected $casts = [
        'fecha'           => 'date',
        'turno'           => 'integer',
        'venta_id_desde'  => 'integer',
        'venta_id_hasta'  => 'integer',
        'abierta_at'      => 'datetime',
        'cerrada_at'      => 'datetime',
        'base_inicial'    => 'float',
        'total_ventas'    => 'float',
        'num_ventas'      => 'integer',
        'esperado'        => 'float',
        'efectivo_fisico' => 'float',
        'diferencia'      => 'float',
    ];
}
