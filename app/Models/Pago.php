<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    public const METODOS = ['efectivo', 'yape', 'tarjeta'];

    protected $fillable = ['alquiler_id', 'monto', 'metodo'];

    public function alquiler(): BelongsTo
    {
        return $this->belongsTo(Alquiler::class);
    }
}
