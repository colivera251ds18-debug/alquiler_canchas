@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
    <h1>Editar usuario</h1>
    <p>Deja la contraseña vacía para conservar la actual.</p>
    <form method="POST" action="{{ route('usuarios.update', $usuario) }}"
          novalidate>
        @csrf
        @method('PUT')
        @include('usuarios._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('usuarios.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
