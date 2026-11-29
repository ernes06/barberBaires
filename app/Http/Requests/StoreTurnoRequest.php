<?php

namespace App\Http\Requests;

use App\Models\Turno;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreTurnoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', Rule::in(Turno::HORARIOS), $this->horaLibre()],
            'servicio' => ['required', Rule::in(array_keys(Turno::SERVICIOS))],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * La hora no puede estar ocupada por otro turno del mismo día que no esté cancelado.
     */
    protected function horaLibre()
    {
        return Rule::unique('turnos', 'hora')->where(function ($query) {
            $query->whereDate('fecha', $this->input('fecha'))->where('estado', '!=', 'cancelado');
        });
    }

    /**
     * Si el turno es para hoy, la hora no puede haber pasado.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['fecha', 'hora'])) {
                    return;
                }

                if ($this->date('fecha')->isToday() && $this->input('hora') <= now()->format('H:i')) {
                    $validator->errors()->add('hora', 'Ese horario de hoy ya pasó.');
                }
            },
        ];
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Elegí un cliente.',
            'cliente_id.exists' => 'El cliente elegido no existe.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha no es válida.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required' => 'Elegí una hora.',
            'hora.in' => 'Elegí una hora de la lista.',
            'hora.unique' => 'Ya hay un turno a esa hora ese día.',
            'servicio.required' => 'Elegí un servicio.',
            'servicio.in' => 'Elegí un servicio de la lista.',
            'notas.max' => 'Las notas no pueden tener más de 1000 caracteres.',
        ];
    }
}
