<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Relaciones ──────────────────────────────────────────────────
    public function docente(): HasOne
    {
        return $this->hasOne(Docente::class);
    }

    // ── Helpers ─────────────────────────────────────────────────────
    public function esAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function estaActivo(): bool
    {
        return $this->status === 'active';
    }
}