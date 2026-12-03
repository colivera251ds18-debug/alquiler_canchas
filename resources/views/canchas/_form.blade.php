<label>Nombre
    <input name="nombre" value="{{ old('nombre', $cancha->nombre) }}"
           @error('nombre') aria-invalid="true" @enderror>
    @error('nombre') <small>{{ $message }}</small> @enderror
</label>
<div class="grid">
    <label>Tipo
        <select name="tipo" @error('tipo') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach (\App\Models\Cancha::TIPOS as $opcion)
                <option @selected(old('tipo', $cancha->tipo) === $opcion)>
                    {{ $opcion }}</option>
            @endforeach
        </select>
        @error('tipo') <small>{{ $message }}</small> @enderror
    </label>
    <label>Precio por hora (S/)
        <input type="number" step="0.01" name="precio_hora"
               value="{{ old('precio_hora', $cancha->precio_hora) }}"
               @error('precio_hora') aria-invalid="true" @enderror>
        @error('precio_hora') <small>{{ $message }}</small> @enderror
    </label>
</div>
