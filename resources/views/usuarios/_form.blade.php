<div class="grid">
    <label>Nombre
        <input name="name" value="{{ old('name', $usuario->name) }}"
               @error('name') aria-invalid="true" @enderror>
        @error('name') <small>{{ $message }}</small> @enderror
    </label>
    <label>Correo electrónico
        <input type="email" name="email"
               value="{{ old('email', $usuario->email) }}"
               @error('email') aria-invalid="true" @enderror>
        @error('email') <small>{{ $message }}</small> @enderror
    </label>
</div>
<div class="grid">
    <label>Rol
        <select name="rol" @error('rol') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach (\App\Models\User::ROLES as $clave => $nombre)
                <option value="{{ $clave }}"
                    @selected(old('rol', $usuario->rol) === $clave)>
                    {{ $nombre }}</option>
            @endforeach
        </select>
        @error('rol') <small>{{ $message }}</small> @enderror
    </label>
    <label>Cancha (solo cajeros)
        <select name="cancha_id"
                @error('cancha_id') aria-invalid="true" @enderror>
            <option value="">Sin cancha</option>
            @foreach ($canchas as $cancha)
                <option value="{{ $cancha->id }}"
                    @selected(old('cancha_id', $usuario->cancha_id) == $cancha->id)>
                    {{ $cancha->nombre }}</option>
            @endforeach
        </select>
        @error('cancha_id') <small>{{ $message }}</small> @enderror
    </label>
</div>
<div class="grid">
    <label>Contraseña
        <input type="password" name="password" autocomplete="new-password"
               @error('password') aria-invalid="true" @enderror>
        @error('password') <small>{{ $message }}</small> @enderror
    </label>
    <label>Repite la contraseña
        <input type="password" name="password_confirmation"
               autocomplete="new-password">
    </label>
</div>
