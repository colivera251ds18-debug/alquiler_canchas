<?php

namespace Tests\Feature;

use App\Models\Alquiler;
use App\Models\Cancha;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Casos de prueba de la Guía 06 adaptada (alquileres, cruces y agenda)
class AlquileresTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function usuario(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    // Datos válidos: Cancha 1, dentro de 10 días a las 10:00, 1 hora
    private function datos(array $cambios = []): array
    {
        return $cambios + [
            'dni' => Cliente::value('dni'),
            'cancha_id' => Cancha::where('nombre', 'Cancha 1')->value('id'),
            'fecha' => today()->addDays(10)->toDateString(),
            'hora' => '10:00',
            'horas' => 1,
        ];
    }

    public function test_turnos_de_una_hora_de_8_a_22(): void
    {
        $turnos = Alquiler::turnos();
        $this->assertCount(15, $turnos);
        $this->assertSame('08:00', $turnos[0]);
        $this->assertSame('22:00', end($turnos));
    }

    public function test_cajero_solo_lista_alquileres_de_su_cancha(): void
    {
        $cajero = $this->usuario('cajero1@canchas.test');
        $respuesta = $this->actingAs($cajero)->get('/alquileres')->assertOk();

        $canchas = $respuesta->viewData('alquileres')->pluck('cancha_id')->unique();
        $this->assertEquals([$cajero->cancha_id], $canchas->values()->all());
    }

    public function test_filtra_por_estado(): void
    {
        $respuesta = $this->actingAs($this->usuario('admin@canchas.test'))
            ->get('/alquileres?estado=pagado')->assertOk();

        $this->assertEquals(['pagado'],
            $respuesta->viewData('alquileres')->pluck('estado')->unique()->values()->all());
    }

    public function test_hora_fuera_de_la_lista_es_rechazada(): void
    {
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->post('/alquileres', $this->datos(['hora' => '10:30']))
            ->assertSessionHasErrors('hora');
    }

    public function test_no_termina_despues_del_cierre(): void
    {
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->post('/alquileres', $this->datos(['hora' => '21:00', 'horas' => 3]))
            ->assertSessionHasErrors([
                'horas' => 'El alquiler debe terminar a más tardar a las 23:00.',
            ]);
    }

    public function test_cliente_no_puede_estar_en_dos_canchas_a_la_vez(): void
    {
        $admin = $this->actingAs($this->usuario('admin@canchas.test'));
        $admin->post('/alquileres', $this->datos())->assertSessionHasNoErrors();

        $otra = Cancha::where('nombre', 'Cancha 2')->value('id');
        $admin->post('/alquileres', $this->datos(['cancha_id' => $otra]))
            ->assertSessionHasErrors([
                'dni' => 'El cliente ya tiene un alquiler que se cruza con ese horario.',
            ]);
    }

    public function test_cancelar_libera_el_horario(): void
    {
        $cajero = $this->actingAs($this->usuario('cajero1@canchas.test'));
        $cajero->post('/alquileres', $this->datos())->assertSessionHasNoErrors();
        $alquiler = Alquiler::latest('id')->first();

        $cajero->patch("/alquileres/{$alquiler->id}/cancelar")->assertSessionHas('ok');

        $otroDni = Cliente::where('dni', '!=', $this->datos()['dni'])->value('dni');
        $cajero->post('/alquileres', $this->datos(['dni' => $otroDni]))
            ->assertSessionHasNoErrors();
    }

    public function test_reprogramar_sin_cambios_no_se_cruza_consigo_mismo(): void
    {
        $cajero = $this->actingAs($this->usuario('cajero1@canchas.test'));
        $cajero->post('/alquileres', $this->datos());
        $alquiler = Alquiler::latest('id')->first();

        $cajero->put("/alquileres/{$alquiler->id}", $this->datos())
            ->assertSessionHasNoErrors()
            ->assertSessionHas('ok', 'Alquiler reprogramado.');

        // Cambia a 2 horas: el total se recalcula
        $cajero->put("/alquileres/{$alquiler->id}", $this->datos(['horas' => 2]));
        $this->assertEquals(100, $alquiler->fresh()->total);
    }

    public function test_un_alquiler_pagado_no_se_reprograma(): void
    {
        $cajero = $this->actingAs($this->usuario('cajero1@canchas.test'));
        $cajero->post('/alquileres', $this->datos());
        $alquiler = Alquiler::latest('id')->first();
        $cajero->patch("/alquileres/{$alquiler->id}/pagar", ['metodo' => 'yape']);

        $cajero->get("/alquileres/{$alquiler->id}/edit")
            ->assertRedirect("/alquileres/{$alquiler->id}")
            ->assertSessionHas('error',
                'Un alquiler pagado o cancelado ya no se puede reprogramar.');
    }

    public function test_cajero_no_reprograma_alquileres_de_otra_cancha(): void
    {
        $ajeno = Alquiler::whereHas('cancha',
            fn ($q) => $q->where('nombre', 'Cancha 2'))->first();

        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->get("/alquileres/{$ajeno->id}/edit")
            ->assertForbidden()
            ->assertSee('Este alquiler es de otra cancha.');
    }

    public function test_agenda_del_cajero_ignora_otra_cancha(): void
    {
        $cajero = $this->usuario('cajero1@canchas.test');
        $otra = Cancha::where('nombre', 'Cancha 2')->value('id');

        $respuesta = $this->actingAs($cajero)->get("/agenda?cancha=$otra")->assertOk();

        $this->assertSame($cajero->cancha_id, $respuesta->viewData('cancha')->id);
        $this->assertCount(15, $respuesta->viewData('agenda'));
    }

    public function test_agenda_marca_todas_las_horas_de_un_alquiler_largo(): void
    {
        $cajero = $this->actingAs($this->usuario('cajero1@canchas.test'));
        $cajero->post('/alquileres', $this->datos(['hora' => '09:00', 'horas' => 3]));
        $alquiler = Alquiler::latest('id')->first();

        $agenda = $cajero->get('/agenda?fecha=' . $this->datos()['fecha'])
            ->viewData('agenda');

        foreach (['09:00', '10:00', '11:00'] as $hora) {
            $this->assertSame($alquiler->id, $agenda[$hora]?->id);
        }
        $this->assertNull($agenda['12:00']);
    }
}
