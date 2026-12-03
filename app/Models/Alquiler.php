<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alquiler extends Model
{
    use HasFactory;

    protected $table = 'alquileres';

    protected $fillable = [
        'cliente_id', 'cancha_id', 'user_id',
        'inicio', 'fin', 'total', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fin' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    // Alquileres vigentes que ocupan parte de ese horario (RN06)
    public function scopeQueSeCruzan($consulta, $inicio, $fin): void
    {
        $consulta->where('estado', '!=', 'cancelado')
            ->where('inicio', '<', $fin)
            ->where('fin', '>', $inicio);
    }

    // Cambia el estado solo si todavía está pendiente
    public function pasarA(string $estado): bool
    {
        return static::whereKey($this->id)
            ->where('estado', 'pendiente')
            ->update(['estado' => $estado]) === 1;
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function cancha(): BelongsTo
    {
        return $this->belongsTo(Cancha::class);
    }

    // Usuario que registró el alquiler
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pago(): HasOne
    {
        return $this->hasOne(Pago::class);
    }
}
