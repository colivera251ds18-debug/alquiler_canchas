@extends('layouts.app')

@section('titulo', 'Alquileres')

@section('contenido')
    <hgroup>
        <h1>Alquileres del {{ $fecha->format('d/m/Y') }}</h1>
        <p>Total: {{ $alquileres->count() }} · Pagado: S/
            {{ number_format($alquileres->where('estado', 'pagado')->sum('total'), 2) }}</p>
    </hgroup>

    <form method="GET">
        <div class="grid">
            <input type="date" name="fecha" aria-label="Fecha"
                   value="{{ $fecha->format('Y-m-d') }}">
            <button type="submit">Ver día</button>
        </div>
    </form>

    <p><a href="{{ route('alquileres.create') }}" role="button">
        Registrar alquiler</a></p>

    <table>
        <thead>
        <tr><th>Horario</th><th>Cancha</th><th>Cliente</th><th>Total</th>
            <th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($alquileres as $alquiler)
            <tr>
                <td>{{ $alquiler->inicio->format('H:i') }} a
                    {{ $alquiler->fin->format('H:i') }}</td>
                <td>{{ $alquiler->cancha->nombre }}</td>
                <td>{{ $alquiler->cliente->apellidos }},
                    {{ $alquiler->cliente->nombres }}</td>
                <td>S/ {{ $alquiler->total }}</td>
                <td>{{ ucfirst($alquiler->estado) }}</td>
                <td><a href="{{ route('alquileres.show', $alquiler) }}">
                    Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No hay alquileres este día.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
