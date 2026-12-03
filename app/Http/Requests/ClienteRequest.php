<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // los permisos se revisan en las rutas
    }

    public function rules(): array
    {
        return [
            'dni' => ['required', 'digits:8',
                Rule::unique('clientes', 'dni')
                    ->ignore($this->route('cliente'))],
            'nombres' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'telefono' => ['nullable', 'digits:9', 'starts_with:9'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Escribe como máximo :max caracteres.',
            'dni.digits' => 'El DNI debe tener 8 dígitos.',
            'dni.unique' => 'Ya existe un cliente con este DNI.',
            'telefono.digits' => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
        ];
    }
}
