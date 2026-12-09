@extends('layouts.app')

@section('titulo', 'Reprogramar alquiler')

@section('contenido')
    <h1>Reprogramar alquiler</h1>
    <p>El total se vuelve a calcular con el precio de la cancha elegida.</p>

    <form method="POST" action="{{ route('alquileres.update', $alquiler) }}" novalidate>
        @csrf
        @method('PUT')
        @include('alquileres._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('alquileres.show', $alquiler) }}">Cancelar</a>
        </div>
    </form>
@endsection
