<?php
// ═══════════════════════════════════════════════
// app/Models/Asistencia.php
// ═══════════════════════════════════════════════
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Asistencia extends Model
{
    protected $fillable = [
        'alumno_id','seccion_id','anio_lectivo_id','docente_id',
        'fecha','hora_registro','estado','observacion','tipo_registro',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function alumno(): BelongsTo     { return $this->belongsTo(Alumno::class); }
    public function seccion(): BelongsTo    { return $this->belongsTo(Seccion::class); }
    public function anioLectivo(): BelongsTo{ return $this->belongsTo(AnioLectivo::class,'anio_lectivo_id'); }
    public function docente(): BelongsTo    { return $this->belongsTo(Docente::class); }
    public function justificacion(): HasOne { return $this->hasOne(Justificacion::class); }

    public function scopePresente($q)    { return $q->where('estado','presente'); }
    public function scopeTardanza($q)    { return $q->where('estado','tardanza'); }
    public function scopeFalta($q)       { return $q->where('estado','falta'); }
    public function scopeJustificado($q) { return $q->where('estado','justificado'); }
}