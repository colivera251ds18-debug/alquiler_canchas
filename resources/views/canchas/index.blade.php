@extends('layouts.app')

@section('titulo', 'Canchas')

@section('contenido')
    <hgroup>
        <h1>Canchas</h1>
        <p>Total: {{ $canchas->total() }}</p>
    </hgroup>

    @if (auth()->user()->tieneRol('administrador'))
        <form method="GET">
            <div class="grid">
                <select name="tipo" aria-label="Tipo">
                    <option value="">Todos los tipos</option>
                    @foreach (\App\Models\Cancha::TIPOS as $opcion)
                        <option @selected($tipo === $opcion)>{{ $opcion }}</option>
                    @endforeach
                </select>
                <select name="estado" aria-label="Estado">
                    <option value="">Todos los estados</option>
                    <option value="activas"
                        @selected($estado === 'activas')>Activas</option>
                    <option value="inactivas"
                        @selected($estado === 'inactivas')>Inactivas</option>
                </select>
                <button type="submit">Filtrar</button>
            </div>
        </form>

        <p><a href="{{ route('canchas.create') }}" role="button">
            Registrar cancha</a></p>
    @endif

    <table>
        <thead>
        <tr><th>Cancha</th><th>Tipo</th><th>Precio por hora</th>
            <th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($canchas as $cancha)
            <tr>
                <td>{{ $cancha->nombre }}</td>
                <td>{{ $cancha->tipo }}</td>
                <td>S/ {{ $cancha->precio_hora }}</td>
                <td><x-estado :activa="$cancha->activa" /></td>
                <td><a href="{{ route('canchas.show', $cancha) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="5">No se encontraron canchas.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $canchas->links('partials.paginacion') }}
@endsection
