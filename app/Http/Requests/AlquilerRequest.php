<?php

namespace App\Http\Requests;

use App\Models\Alquiler;
use App\Models\Cancha;
use App\Models\Cliente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AlquilerRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Al reprogramar, el alquiler debe ser de su cancha (policy)
        if ($alquiler = $this->route('alquiler')) {
            Gate::authorize('gestionar', $alquiler);
        }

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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;       // primero deben pasar las reglas básicas
            }

            $inicio = Carbon::parse($this->input('inicio'));
            $fin = $inicio->copy()->addHours($this->integer('horas'));
            $cierre = $inicio->copy()->setTimeFromTimeString(Alquiler::CIERRE);
            $actual = $this->route('alquiler');   // null al registrar

            // RN09: el alquiler termina dentro del horario de atención
            if ($fin->gt($cierre)) {
                $validator->errors()->add('horas',
                    'El alquiler debe terminar a más tardar a las ' . Alquiler::CIERRE . '.');

                return;
            }

            $hayCruce = fn (string $campo, $valor) => Alquiler::query()
                ->where($campo, $valor)
                ->queSeCruzan($inicio, $fin)
                ->when($actual, fn ($q) => $q->whereKeyNot($actual->getKey()))
                ->exists();

            // RN06: la cancha no puede estar ocupada dos veces
            if ($hayCruce('cancha_id', $this->input('cancha_id'))) {
                $validator->errors()->add('inicio',
                    'La cancha ya está ocupada en ese horario.');
            }

            // RN08: el cliente no puede estar en dos canchas a la vez
            $clienteId = Cliente::where('dni', $this->input('dni'))->value('id');
            if ($hayCruce('cliente_id', $clienteId)) {
                $validator->errors()->add('dni',
                    'El cliente ya tiene un alquiler que se cruza con ese horario.');
            }
        });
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
