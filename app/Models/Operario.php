<?php

// app/Models/Operario.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Operario extends Model
{
    protected $table = 'operarios';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Si tu tabla usa timestamps personalizados
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'identificacion',
        'nombre',
        'apellidos',
        'edad'
    ];
}
