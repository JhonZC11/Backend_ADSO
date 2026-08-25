<?php

// app/Models/Operario.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Cliente extends Model
{
    protected $table = 'clientes';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Si tu tabla usa timestamps personalizados
    //const CREATED_AT = 'created_at';
    //const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'nombre',
        'apellidos',
        'identificacion',
        'telefono',
        'email',
        'direccion',
        'notas',
    ];
}
