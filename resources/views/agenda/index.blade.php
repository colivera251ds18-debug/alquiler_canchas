@extends('layouts.app')

@section('titulo', 'Agenda')

@section('contenido')
    <h1>Agenda del día</h1>

    <form method="GET" action="{{ route('agenda') }}" class="grid">
        @if ($canchas->count() > 1)
            <label>Cancha
                <select name="cancha" onchange="this.form.submit()">
                    @foreach ($canchas as $c)
                        <option value="{{ $c->id }}" @selected($c->id === $cancha->id)>
                            {{ $c->nombre }} · {{ $c->tipo }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>Fecha
            <input type="date" name="fecha" value="{{ $dia->toDateString() }}"
                   onchange="this.form.submit()">
        </label>
    </form>

    <div class="acciones">
        <a href="{{ route('agenda', ['cancha' => $cancha->id,
            'fecha' => $anterior->toDateString()]) }}">← Día anterior</a>
        <strong>{{ $dia->copy()->locale('es')->translatedFormat('l d \d\e F \d\e Y') }}</strong>
        <a href="{{ route('agenda', ['cancha' => $cancha->id,
            'fecha' => $siguiente->toDateString()]) }}">Día siguiente →</a>
    </div>

    <h2>{{ $cancha->nombre }} <small>{{ $cancha->tipo }} ·
        <x-estado :activa="$cancha->activa" /></small></h2>
    <p>{{ count($agenda) - $libres }} horas ocupadas · {{ $libres }} horas libres</p>

    <table>
        <thead>
        <tr><th>Hora</th><th>Cliente</th><th>Horario</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        @foreach ($agenda as $turno => $alquiler)
            <tr>
                <td><strong>{{ $turno }}</strong></td>
                @if ($alquiler)
                    <td>{{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }}</td>
                    <td>{{ $alquiler->inicio->format('H:i') }} a
                        {{ $alquiler->fin->format('H:i') }}</td>
                    <td><x-estado-alquiler :estado="$alquiler->estado" /></td>
                    <td><a href="{{ route('alquileres.show', $alquiler) }}">Ver</a></td>
                @else
                    <td colspan="3"><em>Libre</em></td>
                    <td>
                        @if ($cancha->activa
                            && $dia->copy()->setTimeFromTimeString($turno)->isFuture())
                            <a href="{{ route('alquileres.create', [
                                'cancha' => $cancha->id,
                                'fecha' => $dia->toDateString(),
                                'hora' => $turno]) }}">Alquilar</a>
                        @endif
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
