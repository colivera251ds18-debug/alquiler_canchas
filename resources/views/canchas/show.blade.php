@extends('layouts.app')

@section('titulo', 'Cancha')

@section('contenido')
    <hgroup>
        <h1>{{ $cancha->nombre }}</h1>
        <p>{{ $cancha->tipo }} · S/ {{ $cancha->precio_hora }} por hora ·
            <x-estado :activa="$cancha->activa" /></p>
    </hgroup>

    <h2>Próximos alquileres</h2>
    @forelse ($proximos as $alquiler)
        <p>{{ $alquiler->inicio->format('d/m/Y H:i') }} a
            {{ $alquiler->fin->format('H:i') }} ·
            {{ $alquiler->cliente->apellidos }},
            {{ $alquiler->cliente->nombres }}</p>
    @empty
        <p>No hay alquileres próximos.</p>
    @endforelse

    <div class="acciones">
        <a href="{{ route('agenda', ['cancha' => $cancha->id]) }}"
           role="button">Ver agenda</a>
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('canchas.edit', $cancha) }}"
               role="button">Editar</a>
            <form method="POST" action="{{ route('canchas.estado', $cancha) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="secondary">
                    {{ $cancha->activa ? 'Desactivar' : 'Activar' }}</button>
            </form>
        @endif
        <a href="{{ route('canchas.index') }}">Volver al listado</a>
    </div>
@endsection
