<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Apoderado extends Model
{
    protected $fillable = [
        'alumno_id','dni','nombres','apellidos',
        'parentesco','telefono','email','es_principal',
    ];

    protected $casts = [
        'es_principal' => 'boolean',
    ];

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->apellidos}, {$this->nombres}";
    }
}