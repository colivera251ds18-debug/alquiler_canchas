<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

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

    public const APERTURA = '08:00';            // RN09
    public const CIERRE = '23:00';
    public const MAX_HORAS = 4;

    public const ESTADOS = ['pendiente', 'pagado', 'cancelado'];

    // De qué estado a cuáles se puede pasar (RF09, RN10)
    public const TRANSICIONES = [
        'pendiente' => ['pagado', 'cancelado'],
        'pagado' => [],
        'cancelado' => [],
    ];

    // Horas de inicio posibles: 08:00, 09:00, ..., 22:00
    public static function turnos(): array
    {
        $turnos = [];
        $hora = Carbon::createFromTimeString(self::APERTURA);
        $cierre = Carbon::createFromTimeString(self::CIERRE);

        while ($hora->lt($cierre)) {
            $turnos[] = $hora->format('H:i');
            $hora->addHour();
        }

        return $turnos;
    }

    public function esEditable(): bool   // RN10
    {
        return $this->estado === 'pendiente';
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function scopeDelDia(Builder $consulta, CarbonInterface $dia): void
    {
        $consulta->whereBetween('inicio', [
            $dia->copy()->startOfDay(),
            $dia->copy()->endOfDay(),
        ]);
    }

    // Alquileres vigentes que ocupan parte de ese horario (RN06, RN08)
    public function scopeQueSeCruzan(Builder $consulta, $inicio, $fin): void
    {
        $consulta->where('estado', '!=', 'cancelado')
            ->where('inicio', '<', $fin)
            ->where('fin', '>', $inicio);
    }

    // El administrador ve todos; el cajero, solo los de su cancha (RN05)
    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if (! $usuario->tieneRol('administrador')) {
            $consulta->where('cancha_id', $usuario->cancha_id ?? 0);
        }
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
