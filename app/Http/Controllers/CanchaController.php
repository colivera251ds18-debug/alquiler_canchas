<?php

namespace App\Http\Controllers;

use App\Http\Requests\CanchaRequest;
use App\Models\Cancha;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->input('tipo');
        $estado = $request->input('estado');

        $canchas = Cancha::visiblesPara($request->user())
            ->when($tipo, fn ($q) => $q->where('tipo', $tipo))
            ->when($estado, fn ($q) => $q->where('activa', $estado === 'activas'))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('canchas.index', compact('canchas', 'tipo', 'estado'));
    }

    public function create()
    {
        return view('canchas.create', ['cancha' => new Cancha()]);
    }

    public function store(CanchaRequest $request)
    {
        Cancha::create($request->validated());

        return redirect()->route('canchas.index')
            ->with('ok', 'Cancha registrada.');
    }

    public function show(Request $request, Cancha $cancha)
    {
        abort_unless($request->user()->atiende($cancha->id),
            403, 'Solo puedes ver la cancha donde trabajas.');

        $proximos = $cancha->alquileres()
            ->with('cliente')
            ->where('estado', 'pendiente')
            ->where('inicio', '>=', now())
            ->orderBy('inicio')
            ->take(10)
            ->get();

        return view('canchas.show', compact('cancha', 'proximos'));
    }

    public function edit(Cancha $cancha)
    {
        return view('canchas.edit', compact('cancha'));
    }

    public function update(CanchaRequest $request, Cancha $cancha)
    {
        $cancha->update($request->validated());

        return redirect()->route('canchas.show', $cancha)
            ->with('ok', 'Datos de la cancha actualizados.');
    }

    public function cambiarEstado(Cancha $cancha)
    {
        $cancha->update(['activa' => ! $cancha->activa]);

        return back()->with('ok',
            $cancha->activa ? 'Cancha activada.' : 'Cancha desactivada.');
    }
}
