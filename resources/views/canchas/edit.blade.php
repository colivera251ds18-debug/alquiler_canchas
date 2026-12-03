@extends('layouts.app')

@section('titulo', 'Editar cancha')

@section('contenido')
    <h1>Editar cancha</h1>
    <form method="POST" action="{{ route('canchas.update', $cancha) }}"
          novalidate>
        @csrf
        @method('PUT')
        @include('canchas._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('canchas.show', $cancha) }}">Cancelar</a>
        </div>
    </form>
@endsection
