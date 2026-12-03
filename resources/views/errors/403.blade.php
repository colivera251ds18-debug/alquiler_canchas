@extends('layouts.app')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <article class="aviso-error">
        <h1>403 · Acceso denegado</h1>
        <p>{{ $exception->getMessage() }}</p>
        <a href="{{ route('inicio') }}" role="button">Volver al inicio</a>
    </article>
@endsection
