<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seccion extends Model
{
    
    protected $table = 'secciones';

    protected $fillable = ['anio_lectivo_id','grado_id','nombre','turno','docente_id'];

    public function anioLectivo(): BelongsTo { return $this->belongsTo(AnioLectivo::class,'anio_lectivo_id'); }
    public function grado(): BelongsTo       { return $this->belongsTo(Grado::class); }
    public function docente(): BelongsTo     { return $this->belongsTo(Docente::class); }
    public function matriculas(): HasMany    { return $this->hasMany(Matricula::class); }
    public function asistencias(): HasMany   { return $this->hasMany(Asistencia::class); }
    public function horarios(): HasMany      { return $this->hasMany(Horario::class); }
    public function incidencias(): HasMany   { return $this->hasMany(Incidencia::class); }

    public function getNombreCompletoAttribute(): string
    {
        return ($this->grado->nombre ?? '') . ' "' . $this->nombre . '" — ' . ($this->anioLectivo->nombre ?? '');
    }

    public function countAlumnos(): int
    {
        return $this->matriculas()->where('estado','activo')->count();
    }
}