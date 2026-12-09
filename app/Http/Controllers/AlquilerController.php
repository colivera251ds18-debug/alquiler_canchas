<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlquilerRequest;
use App\Models\Alquiler;
use App\Models\Cancha;
use App\Models\Cliente;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AlquilerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'estado' => ['nullable', Rule::in(Alquiler::ESTADOS)],
            'cancha' => ['nullable', 'integer'],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in' => 'El estado del filtro no es válido.',
        ]);

        $consulta = Alquiler::query()
            ->visiblesPara($request->user())
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('cancha'),
                fn ($q) => $q->where('cancha_id', $request->input('cancha')))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('cliente', function ($c) use ($buscar) {
                    $c->where(function ($c) use ($buscar) {
                        $c->where('apellidos', 'ilike', "%$buscar%")
                            ->orWhere('dni', 'like', "$buscar%");
                    });
                });
            });

        // Lo cobrado con los mismos filtros, antes de paginar
        $cobrado = (clone $consulta)->where('estado', 'pagado')->sum('total');

        $alquileres = $consulta->with(['cliente', 'cancha'])
            ->orderByDesc('inicio')
            ->paginate(15)
            ->withQueryString();

        return view('alquileres.index', [
            'alquileres' => $alquileres,
            'cobrado' => $cobrado,
            'canchas' => Cancha::visiblesPara($request->user())
                ->orderBy('nombre')->get(),
        ]);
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
