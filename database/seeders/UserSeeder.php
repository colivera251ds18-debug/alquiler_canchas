<?php

namespace Database\Seeders;

use App\Models\Cancha;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // La contraseña de las tres cuentas es: password
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@canchas.test',
            'rol' => 'administrador',
        ]);

        foreach ([1, 2] as $n) {
            User::factory()->create([
                'name' => "Cajero $n",
                'email' => "cajero$n@canchas.test",
                'rol' => 'cajero',
                'cancha_id' => Cancha::where('nombre', "Cancha $n")->value('id'),
            ]);
        }
    }
}
