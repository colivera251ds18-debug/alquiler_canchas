<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['dni', 'nombres', 'apellidos', 'telefono'];

    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class);
    }

    // Pagos del cliente a través de sus alquileres
    public function pagos(): HasManyThrough
    {
        return $this->hasManyThrough(Pago::class, Alquiler::class);
    }
}
