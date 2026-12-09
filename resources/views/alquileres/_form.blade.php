<div class="grid">
    <label>DNI del cliente
        <input name="dni" maxlength="8" value="{{ old('dni', $dni) }}"
               @error('dni') aria-invalid="true" @enderror>
        @error('dni') <small>{{ $message }}</small> @enderror
    </label>
    <label>Cancha
        <select name="cancha_id" @error('cancha_id') aria-invalid="true" @enderror>
            @foreach ($canchas as $cancha)
                <option value="{{ $cancha->id }}"
                    @selected(old('cancha_id', $alquiler->cancha_id) == $cancha->id)>
                    {{ $cancha->nombre }} · {{ $cancha->tipo }} ·
                    S/ {{ $cancha->precio_hora }}</option>
            @endforeach
        </select>
        @error('cancha_id') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Fecha
        <input type="date" name="fecha" value="{{ old('fecha', $fecha) }}"
               @error('fecha') aria-invalid="true" @enderror>
        @error('fecha') <small>{{ $message }}</small> @enderror
    </label>
    <label>Hora de inicio
        <select name="hora" @error('hora') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach ($turnos as $t)
                <option value="{{ $t }}" @selected(old('hora', $hora) === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('hora') <small>{{ $message }}</small> @enderror
        @error('inicio') <small>{{ $message }}</small> @enderror
    </label>
    <label>Horas
        <input type="number" name="horas" min="1"
               max="{{ \App\Models\Alquiler::MAX_HORAS }}"
               value="{{ old('horas', $horas) }}"
               @error('horas') aria-invalid="true" @enderror>
        @error('horas') <small>{{ $message }}</small> @enderror
    </label>
</div>
