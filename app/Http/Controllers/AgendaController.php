<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\Cancha;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'cancha' => ['nullable', 'integer'],
        ]);

        $usuario = $request->user();
        $dia = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))
            : today();

        // El cajero solo tiene su cancha en la lista (RN05)
        $canchas = Cancha::visiblesPara($usuario)->orderBy('nombre')->get();
        $cancha = $canchas->firstWhere('id', $request->integer('cancha'))
            ?? $canchas->first();

        abort_if(! $cancha, 403,
            'Tu cuenta no tiene una cancha asignada. Pide al administrador que la asigne.');

        $alquileres = Alquiler::query()
            ->where('cancha_id', $cancha->id)
            ->delDia($dia)
            ->where('estado', '!=', 'cancelado')
            ->with('cliente')
            ->orderBy('inicio')
            ->get();

        // Para cada hora, el alquiler que la ocupa (o null si está libre)
        $agenda = [];
        foreach (Alquiler::turnos() as $turno) {
            $hora = $dia->copy()->setTimeFromTimeString($turno);
            $agenda[$turno] = $alquileres->first(
                fn ($a) => $a->inicio->lte($hora) && $a->fin->gt($hora));
        }

        return view('agenda.index', [
            'dia' => $dia,
            'anterior' => $dia->copy()->subDay(),
            'siguiente' => $dia->copy()->addDay(),
            'cancha' => $cancha,
            'canchas' => $canchas,
            'agenda' => $agenda,
            'libres' => count(array_filter($agenda, fn ($a) => $a === null)),
        ]);
    }
}
