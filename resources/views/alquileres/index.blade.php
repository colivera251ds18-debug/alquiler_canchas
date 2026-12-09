@extends('layouts.app')

@section('titulo', 'Alquileres')

@section('contenido')
    <hgroup>
        <h1>Alquileres</h1>
        <p>{{ $alquileres->total() }} encontrados · Cobrado: S/
            {{ number_format($cobrado, 2) }}</p>
    </hgroup>

    <form method="GET" action="{{ route('alquileres.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>
        @if (auth()->user()->tieneRol('administrador'))
            <label>Cancha
                <select name="cancha">
                    <option value="">Todas</option>
                    @foreach ($canchas as $c)
                        <option value="{{ $c->id }}"
                            @selected(request('cancha') == $c->id)>{{ $c->nombre }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                @foreach (\App\Models\Alquiler::ESTADOS as $e)
                    <option value="{{ $e }}" @selected(request('estado') === $e)>
                        {{ ucfirst($e) }}</option>
                @endforeach
            </select>
        </label>
        <label>Cliente
            <input type="search" name="buscar" placeholder="Apellidos o DNI"
                   value="{{ request('buscar') }}">
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('alquileres.index', ['fecha' => today()->toDateString()]) }}">
            Alquileres de hoy</a>
        <a href="{{ route('alquileres.index') }}">Quitar filtros</a>
        <a href="{{ route('alquileres.create') }}" role="button">+ Registrar alquiler</a>
    </div>

    <table>
        <thead>
        <tr><th>Fecha</th><th>Horario</th><th>Cancha</th><th>Cliente</th>
            <th>Total</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($alquileres as $alquiler)
            <tr>
                <td>{{ $alquiler->inicio->format('d/m/Y') }}</td>
                <td>{{ $alquiler->inicio->format('H:i') }} a
                    {{ $alquiler->fin->format('H:i') }}</td>
                <td>{{ $alquiler->cancha->nombre }}</td>
                <td>{{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }}</td>
                <td>S/ {{ $alquiler->total }}</td>
                <td><x-estado-alquiler :estado="$alquiler->estado" /></td>
                <td><a href="{{ route('alquileres.show', $alquiler) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No hay alquileres con esos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $alquileres->links('partials.paginacion') }}
@endsection
