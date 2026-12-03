@extends('layouts.app')

@section('titulo', 'Alquiler')

@section('contenido')
    <hgroup>
        <h1>{{ $alquiler->cancha->nombre }} ·
            {{ $alquiler->inicio->format('d/m/Y') }}</h1>
        <p>{{ $alquiler->inicio->format('H:i') }} a
            {{ $alquiler->fin->format('H:i') }} ·
            {{ ucfirst($alquiler->estado) }}</p>
    </hgroup>

    <article>
        <p><strong>Cliente:</strong> {{ $alquiler->cliente->apellidos }},
            {{ $alquiler->cliente->nombres }}</p>
        <p><strong>Total:</strong> S/ {{ $alquiler->total }}</p>
        @if ($alquiler->pago)
            <p><strong>Pagado con:</strong> {{ $alquiler->pago->metodo }}</p>
        @endif
        <p><strong>Registrado por:</strong> {{ $alquiler->user->name }}</p>
    </article>

    @if ($alquiler->estado === 'pendiente')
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

    <div class="acciones">
        @if ($alquiler->estado === 'pendiente')
            <form method="POST"
                  action="{{ route('alquileres.cancelar', $alquiler) }}"
                  onsubmit="return confirm('¿Cancelar este alquiler?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="secondary">Cancelar alquiler</button>
            </form>
        @endif
        <a href="{{ route('alquileres.index',
            ['fecha' => $alquiler->inicio->format('Y-m-d')]) }}">Volver al día</a>
    </div>
@endsection
