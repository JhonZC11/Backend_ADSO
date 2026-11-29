<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RevisionInventario extends Model
{
    protected $table = 'revisiones_inventario';

    protected $fillable = ['mes', 'anio', 'fecha'];

    protected $casts = [
        'mes'   => 'integer',
        'anio'  => 'integer',
        'fecha' => 'date',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(RevisionInventarioItem::class, 'revision_id');
    }
}
