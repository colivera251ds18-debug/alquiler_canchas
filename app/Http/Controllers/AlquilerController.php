<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlquilerRequest;
use App\Models\Alquiler;
use App\Models\Cancha;
use App\Models\Cliente;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AlquilerController extends Controller
{
    // Alquileres de un día; si no se elige fecha, los de hoy
    public function index(Request $request)
    {
        $request->validate(['fecha' => ['nullable', 'date']]);
        $fecha = $request->date('fecha') ?? today();

        $alquileres = Alquiler::with(['cliente', 'cancha'])
            ->whereHas('cancha',
                fn ($q) => $q->visiblesPara($request->user()))
            ->whereDate('inicio', $fecha)
            ->orderBy('inicio')
            ->orderBy('cancha_id')
            ->get();

        return view('alquileres.index', compact('alquileres', 'fecha'));
    }

    public function create(Request $request)
    {
        $canchas = Cancha::visiblesPara($request->user())
            ->where('activa', true)
            ->orderBy('nombre')
            ->get();

        return view('alquileres.create', compact('canchas'));
    }

    public function store(AlquilerRequest $request)
    {
        $inicio = $request->date('inicio');
        $fin = $inicio->copy()->addHours($request->integer('horas'));

        $alquiler = DB::transaction(function () use ($request, $inicio, $fin) {
            // Mientras se guarda, nadie más puede alquilar esta cancha
            $cancha = Cancha::lockForUpdate()->find($request->cancha_id);

            if ($cancha->alquileres()->queSeCruzan($inicio, $fin)->exists()) {
                throw ValidationException::withMessages([
                    'inicio' => 'La cancha ya está ocupada en ese horario.',
                ]);
            }

            return $cancha->alquileres()->create([
                'cliente_id' => Cliente::where('dni', $request->dni)->value('id'),
                'user_id' => $request->user()->id,
                'inicio' => $inicio,
                'fin' => $fin,
                'total' => $cancha->precio_hora * $request->integer('horas'),
                'estado' => 'pendiente',
            ]);
        });

        return redirect()->route('alquileres.show', $alquiler)
            ->with('ok', 'Alquiler registrado.');
    }

    public function show(Request $request, Alquiler $alquiler)
    {
        $this->comprobarCancha($request, $alquiler);

        return view('alquileres.show', compact('alquiler'));
    }

    public function pagar(Request $request, Alquiler $alquiler)
    {
        $this->comprobarCancha($request, $alquiler);

        $datos = $request->validate(
            ['metodo' => ['required', Rule::in(Pago::METODOS)]],
            ['metodo' => 'Selecciona un método de pago.']);

        $pagado = DB::transaction(function () use ($alquiler, $datos) {
            if (! $alquiler->pasarA('pagado')) {
                return false;
            }

            $alquiler->pago()->create([
                'monto' => $alquiler->total,
                'metodo' => $datos['metodo'],
            ]);

            return true;
        });

        return $pagado
            ? back()->with('ok', 'Pago registrado.')
            : back()->with('error', 'Este alquiler ya no está pendiente.');
    }

    public function cancelar(Request $request, Alquiler $alquiler)
    {
        $this->comprobarCancha($request, $alquiler);

        return $alquiler->pasarA('cancelado')
            ? back()->with('ok', 'Alquiler cancelado.')
            : back()->with('error', 'Este alquiler ya no está pendiente.');
    }

    private function comprobarCancha(Request $request, Alquiler $alquiler): void
    {
        abort_unless($request->user()->atiende($alquiler->cancha_id),
            403, 'Este alquiler es de otra cancha.');
    }
}
