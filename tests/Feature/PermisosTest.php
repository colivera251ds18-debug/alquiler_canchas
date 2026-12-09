<?php

namespace Tests\Feature;

use App\Models\Alquiler;
use App\Models\Cancha;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Las 10 pruebas de permisos del paso 8.2, automatizadas
class PermisosTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function usuario(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_01_clientes_sin_ingresar_lleva_al_login(): void
    {
        $this->get('/clientes')->assertRedirect(route('login'));
    }

    public function test_02_contrasena_equivocada_es_rechazada(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'admin@canchas.test', 'password' => 'mala'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Correo o contraseña incorrectos.']);
        $this->assertGuest();
    }

    public function test_03_cajero_registra_un_cliente(): void
    {
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->post('/clientes', [
                'dni' => '12345678', 'nombres' => 'Ana', 'apellidos' => 'Quispe Rojas',
                'telefono' => '987654321',
            ])
            ->assertSessionHas('ok', 'Cliente registrado.');
        $this->assertDatabaseHas('clientes', ['dni' => '12345678']);
    }

    public function test_04_cajero_solo_ve_su_cancha(): void
    {
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->get('/canchas')
            ->assertOk()
            ->assertSee('Cancha 1')
            ->assertDontSee('Cancha 2');
    }

    public function test_05_cajero_no_abre_otra_cancha(): void
    {
        $otra = Cancha::where('nombre', 'Cancha 2')->first();
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->get("/canchas/{$otra->id}")
            ->assertForbidden()
            ->assertSee('Solo puedes ver la cancha donde trabajas.');
    }

    public function test_06_cajero_no_abre_usuarios(): void
    {
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->get('/usuarios')
            ->assertForbidden();
    }

    public function test_07_administrador_desactiva_una_cancha(): void
    {
        $cancha = Cancha::where('nombre', 'Cancha 3')->first();
        $this->actingAs($this->usuario('admin@canchas.test'))
            ->patch("/canchas/{$cancha->id}/estado")
            ->assertSessionHas('ok', 'Cancha desactivada.');
        $this->assertFalse($cancha->fresh()->activa);
    }

    public function test_08_no_se_elimina_un_cliente_con_alquileres(): void
    {
        $cliente = Cliente::has('alquileres')->first();
        $this->actingAs($this->usuario('admin@canchas.test'))
            ->delete("/clientes/{$cliente->id}")
            ->assertSessionHas('error', 'No se puede eliminar: el cliente tiene alquileres.');
        $this->assertModelExists($cliente);
    }

    public function test_09_no_se_alquila_un_horario_ocupado(): void
    {
        $cajero = $this->usuario('cajero1@canchas.test');
        $dni = Cliente::value('dni');
        $inicio = today()->addWeek()->setTime(10, 0);

        $this->actingAs($cajero)->post('/alquileres', [
            'dni' => $dni, 'cancha_id' => $cajero->cancha_id,
            'fecha' => $inicio->format('Y-m-d'), 'hora' => $inicio->format('H:i'), 'horas' => 2,
        ])->assertSessionHas('ok', 'Alquiler registrado.');

        $this->assertDatabaseHas('alquileres', [
            'cancha_id' => $cajero->cancha_id, 'total' => 100, 'estado' => 'pendiente',
        ]);

        $this->actingAs($cajero)->post('/alquileres', [
            'dni' => $dni, 'cancha_id' => $cajero->cancha_id,
            'fecha' => $inicio->format('Y-m-d'), 'hora' => $inicio->copy()->addHour()->format('H:i'), 'horas' => 1,
        ])->assertSessionHasErrors(['inicio' => 'La cancha ya está ocupada en ese horario.']);

        $this->actingAs($cajero)->post('/alquileres', [
            'dni' => $dni, 'cancha_id' => $cajero->cancha_id,
            'fecha' => $inicio->format('Y-m-d'), 'hora' => $inicio->copy()->addHours(2)->format('H:i'), 'horas' => 1,
        ])->assertSessionHas('ok', 'Alquiler registrado.');
    }

    public function test_10_cobrar_deja_el_alquiler_pagado_una_sola_vez(): void
    {
        $cajero = $this->usuario('cajero1@canchas.test');
        $alquiler = Alquiler::create([
            'cliente_id' => Cliente::value('id'), 'cancha_id' => $cajero->cancha_id,
            'user_id' => $cajero->id, 'inicio' => now()->addDays(10)->setTime(9, 0),
            'fin' => now()->addDays(10)->setTime(10, 0), 'total' => 50,
        ]);

        $this->actingAs($cajero)
            ->patch("/alquileres/{$alquiler->id}/pagar", ['metodo' => 'yape'])
            ->assertSessionHas('ok', 'Pago registrado.');
        $this->assertSame('pagado', $alquiler->fresh()->estado);
        $this->assertDatabaseHas('pagos', ['alquiler_id' => $alquiler->id, 'metodo' => 'yape']);

        // Un alquiler pagado ya no se cobra ni se cancela
        $this->actingAs($cajero)
            ->patch("/alquileres/{$alquiler->id}/pagar", ['metodo' => 'efectivo'])
            ->assertSessionHas('error', 'Este alquiler ya no está pendiente.');
        $this->actingAs($cajero)
            ->patch("/alquileres/{$alquiler->id}/cancelar")
            ->assertSessionHas('error', 'Este alquiler ya no está pendiente.');
    }

    public function test_cajero_no_ve_alquileres_de_otra_cancha(): void
    {
        $ajeno = Alquiler::whereHas('cancha', fn ($q) => $q->where('nombre', 'Cancha 2'))->first();
        $this->actingAs($this->usuario('cajero1@canchas.test'))
            ->get("/alquileres/{$ajeno->id}")
            ->assertForbidden();
    }

    public function test_no_se_alquila_una_hora_que_ya_paso(): void
    {
        $cajero = $this->usuario('cajero1@canchas.test');
        $this->actingAs($cajero)->post('/alquileres', [
            'dni' => Cliente::value('dni'), 'cancha_id' => $cajero->cancha_id,
            'fecha' => today()->subDay()->format('Y-m-d'), 'hora' => '10:00', 'horas' => 1,
        ])->assertSessionHasErrors(['inicio' => 'La hora de inicio ya pasó.']);
    }

    public function test_cancha_inactiva_no_recibe_alquileres(): void
    {
        $inactiva = Cancha::where('activa', false)->first();
        $this->actingAs($this->usuario('admin@canchas.test'))->post('/alquileres', [
            'dni' => Cliente::value('dni'), 'cancha_id' => $inactiva->id,
            'fecha' => now()->addDays(3)->format('Y-m-d'), 'hora' => '10:00', 'horas' => 1,
        ])->assertSessionHasErrors('cancha_id');
    }
}
