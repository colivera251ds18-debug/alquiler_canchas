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
        $alquiler = new Alquiler([
            'cancha_id' => $request->query('cancha'),
        ]);

        return view('alquileres.create', $this->datosFormulario($request, $alquiler, [
            'dni' => $request->query('dni'),
            'fecha' => $request->query('fecha'),
            'hora' => $request->query('hora'),
            'horas' => 1,
        ]));
    }

    public function store(AlquilerRequest $request)
    {
        $alquiler = DB::transaction(function () use ($request) {
            $datos = $this->datosDe($request);

            // Defensa final: mientras se guarda, nadie más alquila esta cancha
            $this->bloquearYComprobar($datos);

            return Alquiler::create($datos + [
                'user_id' => $request->user()->id,
                'estado' => 'pendiente',
            ]);
        });

        return redirect()->route('alquileres.show', $alquiler)
            ->with('ok', 'Alquiler registrado.');
    }

    public function show(Alquiler $alquiler)
    {
        Gate::authorize('view', $alquiler);

        $alquiler->load(['cliente', 'cancha', 'user', 'pago']);

        return view('alquileres.show', compact('alquiler'));
    }

    public function edit(Request $request, Alquiler $alquiler)
    {
        Gate::authorize('gestionar', $alquiler);

        if (! $alquiler->esEditable()) {
            return $this->rechazarEdicion($alquiler);
        }

        return view('alquileres.edit', $this->datosFormulario($request, $alquiler, [
            'dni' => $alquiler->cliente->dni,
            'fecha' => $alquiler->inicio->toDateString(),
            'hora' => $alquiler->inicio->format('H:i'),
            'horas' => (int) $alquiler->inicio->diffInHours($alquiler->fin),
        ]));
    }

    public function update(AlquilerRequest $request, Alquiler $alquiler)
    {
        if (! $alquiler->esEditable()) {
            return $this->rechazarEdicion($alquiler);
        }

        DB::transaction(function () use ($request, $alquiler) {
            $datos = $this->datosDe($request);
            $this->bloquearYComprobar($datos, $alquiler);
            $alquiler->update($datos);
        });

        return redirect()->route('alquileres.show', $alquiler)
            ->with('ok', 'Alquiler reprogramado.');
    }

    public function pagar(Request $request, Alquiler $alquiler)
    {
        Gate::authorize('gestionar', $alquiler);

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

    public function cancelar(Alquiler $alquiler)
    {
        Gate::authorize('gestionar', $alquiler);

        return $alquiler->pasarA('cancelado')
            ? back()->with('ok', 'Alquiler cancelado.')
            : back()->with('error', 'Este alquiler ya no está pendiente.');
    }

    private function datosFormulario(Request $request, Alquiler $alquiler, array $valores): array
    {
        return [
            'alquiler' => $alquiler,
            'canchas' => Cancha::visiblesPara($request->user())
                ->where('activa', true)->orderBy('nombre')->get(),
            'turnos' => Alquiler::turnos(),
        ] + $valores;
    }

    // Calcula fin y total a partir de lo validado (RF08)
    private function datosDe(AlquilerRequest $request): array
    {
        $datos = $request->validated();
        $inicio = Carbon::parse($datos['inicio']);
        $cancha = Cancha::find($datos['cancha_id']);

        return [
            'cliente_id' => Cliente::where('dni', $datos['dni'])->value('id'),
            'cancha_id' => $cancha->id,
            'inicio' => $inicio,
            'fin' => $inicio->copy()->addHours((int) $datos['horas']),
            'total' => $cancha->precio_hora * (int) $datos['horas'],
        ];
    }

    // Bloquea la cancha y vuelve a revisar el cruce dentro de la transacción
    private function bloquearYComprobar(array $datos, ?Alquiler $actual = null): void
    {
        Cancha::whereKey($datos['cancha_id'])->lockForUpdate()->first();

        $ocupada = Alquiler::where('cancha_id', $datos['cancha_id'])
            ->queSeCruzan($datos['inicio'], $datos['fin'])
            ->when($actual, fn ($q) => $q->whereKeyNot($actual->getKey()))
            ->exists();

        if ($ocupada) {
            throw ValidationException::withMessages([
                'inicio' => 'La cancha ya está ocupada en ese horario.',
            ]);
        }
    }

    private function rechazarEdicion(Alquiler $alquiler)
    {
        return redirect()->route('alquileres.show', $alquiler)->with('error',
            'Un alquiler pagado o cancelado ya no se puede reprogramar.');
    }
}
