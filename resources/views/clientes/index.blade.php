@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
    <hgroup>
        <h1>Clientes</h1>
        <p>Total: {{ $clientes->total() }}</p>
    </hgroup>

    <form method="GET" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="DNI o apellidos">
        <button type="submit">Buscar</button>
    </form>

    <p><a href="{{ route('clientes.create') }}" role="button">
        Registrar cliente</a></p>

    <table>
        <thead>
        <tr><th>DNI</th><th>Cliente</th><th>Celular</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($clientes as $cliente)
            <tr>
                <td>{{ $cliente->dni }}</td>
                <td>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</td>
                <td>{{ $cliente->telefono ?? '—' }}</td>
                <td><a href="{{ route('clientes.show', $cliente) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="4">No se encontraron clientes.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $clientes->links('partials.paginacion') }}
@endsection
