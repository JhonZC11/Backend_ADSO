<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiquidacionNomina extends Model
{
    protected $table = 'liquidaciones_nomina';

    protected $fillable = [
        'operario_id',
        'operario_identificacion',
        'operario_nombre',
        'fecha_inicio',
        'fecha_fin',
        'total_procesos',
        'total_kg_procesados',
        'total_kg_resultantes',
        'valor_devengado',
        'ajuste',
        'concepto_ajuste',
        'neto_pagar',
        'estado',
        'fecha_pago',
        'medio_pago',
        'notas',
    ];

    protected $casts = [
        'operario_id'          => 'integer',
        'fecha_inicio'         => 'date:Y-m-d',
        'fecha_fin'            => 'date:Y-m-d',
        'fecha_pago'           => 'date:Y-m-d',
        'total_procesos'       => 'integer',
        'total_kg_procesados'  => 'float',
        'total_kg_resultantes' => 'float',
        'valor_devengado'      => 'float',
        'ajuste'               => 'float',
        'neto_pagar'           => 'float',
    ];

    public function procesos(): HasMany
    {
        return $this->hasMany(LiquidacionNominaProceso::class, 'liquidacion_id');
    }
}
