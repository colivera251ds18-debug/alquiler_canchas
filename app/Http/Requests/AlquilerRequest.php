<?php

namespace App\Http\Requests;

use App\Models\Alquiler;
use App\Models\Cancha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlquilerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Une la fecha y la hora en un solo campo antes de validar
    protected function prepareForValidation(): void
    {
        if ($this->filled('fecha') && $this->filled('hora')) {
            $this->merge([
                'inicio' => $this->input('fecha') . ' ' . $this->input('hora'),
            ]);
        }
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
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', Rule::in(Alquiler::turnos())],
            'inicio' => ['sometimes', 'date', 'after:now'],
            'horas' => ['required', 'integer', 'between:1,' . Alquiler::MAX_HORAS],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'dni.exists' => 'No hay un cliente con este DNI. Regístralo primero.',
            'cancha_id.in' => 'Selecciona una cancha de la lista.',
            'fecha.date_format' => 'Escribe una fecha válida.',
            'hora.in' => 'Selecciona una hora de la lista (horas completas de '
                . Alquiler::APERTURA . ' a 22:00).',
            'inicio.date' => 'Escribe una fecha y hora válidas.',
            'inicio.after' => 'La hora de inicio ya pasó.',
            'horas.integer' => 'Escribe horas completas.',
            'horas.between' => 'Se alquila de 1 a ' . Alquiler::MAX_HORAS . ' horas.',
        ];
    }
}
