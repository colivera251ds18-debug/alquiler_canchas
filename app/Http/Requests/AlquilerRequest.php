<?php

namespace App\Http\Requests;

use App\Models\Cancha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlquilerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Canchas activas que este usuario puede alquilar (RN05 y RN07)
        $canchas = Cancha::visiblesPara($this->user())
            ->where('activa', true)
            ->pluck('id');

        return [
            'dni' => ['required', 'exists:clientes,dni'],
            'cancha_id' => ['required', Rule::in($canchas)],
            // after:now y no after_or_equal:today, para que no se
            // alquile una hora de hoy que ya pasó
            'inicio' => ['required', 'date', 'after:now'],
            'horas' => ['required', 'integer', 'between:1,4'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'dni.exists' => 'No hay un cliente con este DNI. Regístralo primero.',
            'cancha_id.in' => 'Selecciona una cancha de la lista.',
            'inicio.date' => 'Escribe una fecha y hora válidas.',
            'inicio.after' => 'La hora de inicio ya pasó.',
            'horas.integer' => 'Escribe horas completas.',
            'horas.between' => 'Se alquila de 1 a 4 horas.',
        ];
    }
}
