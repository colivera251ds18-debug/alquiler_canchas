<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cancha extends Model
{
    use HasFactory;

    public const TIPOS = ['Fútbol 5', 'Fútbol 7', 'Vóley', 'Básquet'];

    protected $fillable = ['nombre', 'tipo', 'precio_hora', 'activa'];

    protected function casts(): array
    {
        return ['precio_hora' => 'decimal:2', 'activa' => 'boolean'];
    }

    // Usuarios que trabajan en la cancha
    public function personal(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class);
    }

    // El administrador ve todas; el cajero, solo la suya (RN05)
    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if (! $usuario->tieneRol('administrador')) {
            $consulta->where('id', $usuario->cancha_id);
        }
    }
}
