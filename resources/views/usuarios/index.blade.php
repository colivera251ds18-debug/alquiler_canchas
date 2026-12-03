@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <h1>Usuarios</h1>
    <p><a href="{{ route('usuarios.create') }}" role="button">
        Registrar usuario</a></p>

    <table>
        <thead>
        <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Cancha</th>
            <th></th></tr>
        </thead>
        <tbody>
        @foreach ($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->nombreRol() }}</td>
                <td>{{ $usuario->cancha?->nombre ?? '—' }}</td>
                <td class="acciones">
                    <a href="{{ route('usuarios.edit', $usuario) }}">Editar</a>
                    @unless ($usuario->is(auth()->user()))
                        <form method="POST"
                              action="{{ route('usuarios.destroy', $usuario) }}"
                              onsubmit="return confirm('¿Eliminar usuario?')">
                            @csrf
                            @method('DELETE')
                            <button class="secondary outline">Eliminar</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $usuarios->links('partials.paginacion') }}
@endsection
