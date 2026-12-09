@extends('layouts.app')

@section('titulo', 'Cliente')

@section('contenido')
    <hgroup>
        <h1>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</h1>
        <p>DNI {{ $cliente->dni }} · Celular {{ $cliente->telefono ?? '—' }}</p>
    </hgroup>

    <h2>Últimos alquileres</h2>
    @forelse ($alquileres as $alquiler)
        <p>{{ $alquiler->inicio->format('d/m/Y H:i') }} ·
            {{ $alquiler->cancha->nombre }} ·
            S/ {{ $alquiler->total }} · {{ $alquiler->estado }}</p>
    @empty
        <p>No hay alquileres para mostrar.</p>
    @endforelse

    <div class="acciones">
        <a href="{{ route('alquileres.create', ['dni' => $cliente->dni]) }}"
           role="button">Alquilar cancha</a>
        <a href="{{ route('clientes.edit', $cliente) }}"
           role="button">Editar</a>
        @if (auth()->user()->tieneRol('administrador'))
            <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
                  onsubmit="return confirm('¿Eliminar a este cliente?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endif
        <a href="{{ route('clientes.index') }}">Volver al listado</a>
    </div>
@endsection
