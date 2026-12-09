@extends('layouts.app')

@section('titulo', 'Registrar alquiler')

@section('contenido')
    <h1>Registrar alquiler</h1>
    <p>Se alquila por horas completas, de {{ \App\Models\Alquiler::APERTURA }}
        a {{ \App\Models\Alquiler::CIERRE }}.</p>

    <form method="POST" action="{{ route('alquileres.store') }}" novalidate>
        @csrf
        @include('alquileres._form')
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('alquileres.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
