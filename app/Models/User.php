<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'rol', 'cancha_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'administrador' => 'Administrador',
        'cajero' => 'Cajero',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }

    public function nombreRol(): string
    {
        return self::ROLES[$this->rol] ?? 'Sin rol';
    }

    // El administrador atiende todas; el cajero, solo la suya (RN05)
    public function atiende(int $canchaId): bool
    {
        return $this->tieneRol('administrador')
            || $this->cancha_id === $canchaId;
    }

    // Cancha donde trabaja
    public function cancha(): BelongsTo
    {
        return $this->belongsTo(Cancha::class);
    }

    // Alquileres que registró
    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class);
    }
}
