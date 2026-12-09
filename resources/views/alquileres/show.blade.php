@extends('layouts.app')

@section('titulo', 'Alquiler')

@section('contenido')
    <hgroup>
        <h1>{{ $alquiler->cancha->nombre }} ·
            {{ $alquiler->inicio->format('d/m/Y') }}</h1>
        <p>{{ $alquiler->inicio->format('H:i') }} a
            {{ $alquiler->fin->format('H:i') }} ·
            <x-estado-alquiler :estado="$alquiler->estado" /></p>
    </hgroup>

    <article>
        <p><strong>Cliente:</strong>
            <a href="{{ route('clientes.show', $alquiler->cliente) }}">
                {{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }}</a>
            · DNI {{ $alquiler->cliente->dni }}</p>
        <p><strong>Total:</strong> S/ {{ $alquiler->total }}</p>
        @if ($alquiler->pago)
            <p><strong>Pagado con:</strong> {{ $alquiler->pago->metodo }}</p>
        @endif
        <p><strong>Registrado por:</strong> {{ $alquiler->user->name }}</p>
    </article>

    @can('gestionar', $alquiler)
        @if (in_array('pagado', $alquiler->transicionesPermitidas(), true))
            <form method="POST" action="{{ route('alquileres.pagar', $alquiler) }}">
                @csrf
                @method('PATCH')
                <div class="grid">
                    <select name="metodo" aria-label="Método de pago">
                        @foreach (\App\Models\Pago::METODOS as $metodo)
                            <option value="{{ $metodo }}">{{ ucfirst($metodo) }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Cobrar S/ {{ $alquiler->total }}</button>
                </div>
                @error('metodo') <small>{{ $message }}</small> @enderror
            </form>
        @endif
    @endcan

    <div class="acciones">
        @can('gestionar', $alquiler)
            @if ($alquiler->esEditable())
                <a href="{{ route('alquileres.edit', $alquiler) }}" role="button">Reprogramar</a>
            @endif
            @if (in_array('cancelado', $alquiler->transicionesPermitidas(), true))
                <form method="POST" action="{{ route('alquileres.cancelar', $alquiler) }}"
                      onsubmit="return confirm('¿Cancelar este alquiler?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="secondary">Cancelar alquiler</button>
                </form>
            @endif
        @endcan
        <a href="{{ route('agenda', ['cancha' => $alquiler->cancha_id,
            'fecha' => $alquiler->inicio->toDateString()]) }}">Ver agenda del día</a>
    </div>
@endsection
