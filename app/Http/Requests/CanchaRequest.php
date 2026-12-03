<?php

namespace App\Http\Requests;

use App\Models\Cancha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CanchaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60',
                Rule::unique('canchas', 'nombre')
                    ->ignore($this->route('cancha'))],
            'tipo' => ['required', Rule::in(Cancha::TIPOS)],
            'precio_hora' => ['required', 'decimal:0,2', 'between:1,9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Escribe como máximo :max caracteres.',
            'nombre.unique' => 'Ya existe una cancha con este nombre.',
            'tipo.in' => 'Selecciona un tipo de la lista.',
            'precio_hora.decimal' => 'Escribe un número con hasta 2 decimales.',
            'precio_hora.between' => 'El precio debe estar entre 1 y 9999.',
        ];
    }
}
