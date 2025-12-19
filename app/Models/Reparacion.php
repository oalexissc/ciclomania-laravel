<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reparacion extends Model
{
    protected $table = 'reparacions';

    protected $fillable = [
        'tipo_bicicleta',
        'marca',
        'reparacion',
        'dueno',
        'telefono',
        'estado'
    ];

    public static function getReparaciones()
    {
        return self::orderBy('created_at', 'desc')->get();
    }
}
