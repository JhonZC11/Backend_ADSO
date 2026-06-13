<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimientos extends Model
{

    protected $table = 'movimientos';

    protected $fillable = [
        'motivo',
        'documento',
        'fecha_actual',
        'proveedor',
        'nombre_proveedor',
        'fecha_factura',
        'productoId',
        'descripcion_item',
        'cantidad',
        'valor_unitario',
        'valor_total',
        'notas',
        'tipo',
        'stockAnterior',
        'stockNuevo',
    ];

    protected $casts = [
        'fecha_actual'   => 'date:Y-m-d',
        'fecha_factura'  => 'date:Y-m-d',

        'proveedor'      => 'integer',
        'productoId'        => 'string',

        'cantidad'    => 'integer',
        'valor_unitario' => 'float',
        'valor_total'    => 'float',

        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d'
    ];
}
