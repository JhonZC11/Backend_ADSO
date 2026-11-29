<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevisionInventarioItem extends Model
{
    protected $table = 'revision_inventario_items';

    protected $fillable = [
        'revision_id',
        'producto_id',
        'codigo',
        'nombre',
        'unidad',
        'fisico',
        'sistema',
        'diferencia',
    ];

    protected $casts = [
        'fisico'     => 'float',
        'sistema'    => 'float',
        'diferencia' => 'float',
    ];
}
