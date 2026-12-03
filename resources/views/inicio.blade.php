@extends('layouts.app')

@section('contenido')
    <h1>Hola, {{ auth()->user()->name }}</h1>
    <p>Rol: <strong>{{ auth()->user()->nombreRol() }}</strong></p>
    @if (auth()->user()->cancha)
        <p>Trabajas en:
            <strong>{{ auth()->user()->cancha->nombre }}</strong></p>
    @endif
@endsection
