<?php

namespace Database\Seeders;

use App\Models\Cancha;
use Illuminate\Database\Seeder;

class CanchaSeeder extends Seeder
{
    public function run(): void
    {
        $canchas = [
            ['Cancha 1', 'Fútbol 5', 50, true],
            ['Cancha 2', 'Fútbol 7', 80, true],
            ['Cancha 3', 'Vóley', 40, true],
            ['Cancha 4', 'Básquet', 45, true],
            ['Cancha 5', 'Fútbol 5', 50, false], // en mantenimiento
        ];

        foreach ($canchas as [$nombre, $tipo, $precio, $activa]) {
            Cancha::create([
                'nombre' => $nombre,
                'tipo' => $tipo,
                'precio_hora' => $precio,
                'activa' => $activa,
            ]);
        }
    }
}
