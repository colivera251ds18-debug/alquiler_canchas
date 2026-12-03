@extends('layouts.app')

@section('titulo', 'Registrar cancha')

@section('contenido')
    <h1>Registrar cancha</h1>
    <form method="POST" action="{{ route('canchas.store') }}" novalidate>
        @csrf
        @include('canchas._form')
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('canchas.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
