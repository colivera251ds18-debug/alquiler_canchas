<?php

namespace Database\Seeders;

use App\Models\Alquiler;
use App\Models\Cancha;
use App\Models\Cliente;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Database\Seeder;

class AlquilerSeeder extends Seeder
{
    // Alquileres de una hora, de 4 p. m. a 10 p. m., sin cruces
    public function run(): void
    {
        $clientes = Cliente::pluck('id');
        $admin = User::where('rol', 'administrador')->value('id');

        foreach (Cancha::where('activa', true)->get() as $cancha) {
            $registradoPor = $cancha->personal()->value('id') ?? $admin;

            foreach (range(-3, 3) as $dia) {
                foreach (range(16, 21) as $hora) {
                    if (fake()->boolean(40)) {
                        continue; // deja horas libres
                    }

                    $inicio = today()->addDays($dia)->setTime($hora, 0);
                    $estado = 'pendiente';
                    if ($inicio->isPast()) {
                        $estado = fake()->boolean(85) ? 'pagado' : 'cancelado';
                    }

                    $alquiler = Alquiler::create([
                        'cliente_id' => $clientes->random(),
                        'cancha_id' => $cancha->id,
                        'user_id' => $registradoPor,
                        'inicio' => $inicio,
                        'fin' => $inicio->copy()->addHour(),
                        'total' => $cancha->precio_hora,
                        'estado' => $estado,
                    ]);

                    if ($estado === 'pagado') {
                        $alquiler->pago()->create([
                            'monto' => $alquiler->total,
                            'metodo' => fake()->randomElement(Pago::METODOS),
                        ]);
                    }
                }
            }
        }
    }
}
