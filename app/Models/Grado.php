<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grado extends Model
{
    protected $fillable = ['nombre', 'nivel', 'orden'];

    public function secciones(): HasMany
    {
        return $this->hasMany(Seccion::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre . ' ' . ucfirst($this->nivel);
    }
}