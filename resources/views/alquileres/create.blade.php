@extends('layouts.app')

@section('titulo', 'Registrar alquiler')

@section('contenido')
    <h1>Registrar alquiler</h1>
    <form method="POST" action="{{ route('alquileres.store') }}"
          novalidate>
        @csrf
        <div class="grid">
            <label>DNI del cliente
                <input name="dni" maxlength="8" value="{{ old('dni') }}"
                       @error('dni') aria-invalid="true" @enderror>
                @error('dni') <small>{{ $message }}</small> @enderror
            </label>
            <label>Cancha
                <select name="cancha_id"
                        @error('cancha_id') aria-invalid="true" @enderror>
                    @foreach ($canchas as $cancha)
                        <option value="{{ $cancha->id }}"
                            @selected(old('cancha_id') == $cancha->id)>
                            {{ $cancha->nombre }} · {{ $cancha->tipo }} ·
                            S/ {{ $cancha->precio_hora }}</option>
                    @endforeach
                </select>
                @error('cancha_id') <small>{{ $message }}</small> @enderror
            </label>
        </div>
        <div class="grid">
            <label>Fecha y hora de inicio
                <input type="datetime-local" name="inicio"
                       value="{{ old('inicio') }}"
                       @error('inicio') aria-invalid="true" @enderror>
                @error('inicio') <small>{{ $message }}</small> @enderror
            </label>
            <label>Horas
                <input type="number" name="horas" min="1" max="4"
                       value="{{ old('horas', 1) }}"
                       @error('horas') aria-invalid="true" @enderror>
                @error('horas') <small>{{ $message }}</small> @enderror
            </label>
        </div>
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('alquileres.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
