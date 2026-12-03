<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario'); // null al registrar

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150',
                Rule::unique('users', 'email')->ignore($usuario)],
            'rol' => ['required', Rule::in(array_keys(User::ROLES))],
            'cancha_id' => ['nullable', 'required_if:rol,cajero',
                'prohibited_if:rol,administrador',
                'exists:canchas,id'],
            'password' => [$usuario ? 'nullable' : 'required',
                'confirmed', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Escribe como máximo :max caracteres.',
            'email.email' => 'El correo no tiene un formato válido.',
            'email.unique' => 'Ya existe un usuario con este correo.',
            'rol.in' => 'Selecciona un rol de la lista.',
            'cancha_id.required_if' => 'Elige la cancha donde trabaja.',
            'cancha_id.prohibited_if' => 'El administrador no lleva cancha.',
            'cancha_id.exists' => 'Selecciona una cancha de la lista.',
            'password.min' => 'Usa al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
