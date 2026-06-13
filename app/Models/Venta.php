<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'numero_venta',
        'cliente',
        'fecha',
        'notas',
        'producto_codigo',
        'cantidad',
        'precio_unitario',
        'descuento',
        'total',
    ];

    protected $casts = [
        'fecha'           => 'date',
        'cantidad'        => 'integer',
        'precio_unitario' => 'decimal:2',
        'descuento'       => 'decimal:2',
        'total'           => 'decimal:2',
    ];

    /**
     * Relación: la venta pertenece a un producto (por código).
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_codigo', 'codigo');
    }
}