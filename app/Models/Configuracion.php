<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo para la tabla configuracion.
 * Tabla singleton — solo debe haber 1 registro.
 */
class Configuracion extends Model
{
    protected $table = 'configuracion';

    protected $fillable = [
        'nombre_colegio',
        'ruc',
        'direccion',
        'telefono',
        'email',
        'logo_path',
        'hora_entrada',
        'minutos_tolerancia',
    ];

    /**
     * Retorna el registro único de configuración o crea uno por defecto.
     */
    public static function obtener(): self
    {
        return self::firstOrCreate([], [
            'nombre_colegio'    => 'Mi Colegio',
            'hora_entrada'      => '07:30:00',
            'minutos_tolerancia'=> 15,
        ]);
    }
}