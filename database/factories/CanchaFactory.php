<?php

namespace Database\Factories;

use App\Models\Cancha;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cancha>
 */
class CanchaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => 'Cancha '.fake()->unique()->numberBetween(100, 999),
            'tipo' => fake()->randomElement(Cancha::TIPOS),
            'precio_hora' => fake()->randomElement([40, 50, 60, 80]),
        ];
    }
}
