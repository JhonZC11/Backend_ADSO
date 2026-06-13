<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{


    protected $table = 'productos';
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_id',
        'unidad_medida',
        'stock_actual',
        'stock_minimo',
        'stock_maximo',
        'precio_unitario',
        'ubicacion',
        'activo'
    ];

    protected $casts = [
        'categoria_id' => 'string',
        'stock_actual' => 'integer',
        'stock_minimo' => 'integer',
        'stock_maximo' => 'integer',
        'precio_unitario' => 'decimal:2',
        'activo' => 'boolean'
    ];
}
