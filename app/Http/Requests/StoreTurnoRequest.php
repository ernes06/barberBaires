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
            'barbero_id' => ['required', 'exists:barberos,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', Rule::in(Turno::HORARIOS)],
            'servicio' => ['required', Rule::in(array_keys(Turno::SERVICIOS))],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * El turno que se está editando, para no compararlo consigo mismo. Al crear no hay ninguno.
     */
    protected function turnoIgnorado()
    {
        return null;
    }

    /**
     * Reglas que necesitan varios campos juntos: día abierto, hora que no pasó,
     * que termine antes del cierre y que el barbero esté libre.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['fecha', 'hora', 'servicio', 'barbero_id'])) {
                    return;
                }

                $fecha = $this->date('fecha');
                $hora = $this->input('hora');
                $duracion = Turno::SERVICIOS[$this->input('servicio')]['duracion'];

                if (! Turno::abiertoEl($fecha)) {
                    $validator->errors()->add('fecha', 'Ese día la barbería está cerrada (abre de martes a sábado).');
                } elseif ($fecha->isToday() && $hora <= now()->format('H:i')) {
                    $validator->errors()->add('hora', 'Ese horario de hoy ya pasó.');
                } elseif (Turno::minutos($hora) + $duracion > Turno::minutos(Turno::CIERRE)) {
                    $validator->errors()->add('hora', 'Con ese servicio, el turno termina después del cierre ('.Turno::CIERRE.').');
                } elseif (Turno::ocupado($fecha, $hora, $duracion, $this->input('barbero_id'), $this->turnoIgnorado())) {
                    $validator->errors()->add('hora', 'El barbero ya tiene un turno en ese horario.');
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
            'barbero_id.required' => 'Elegí un barbero.',
            'barbero_id.exists' => 'El barbero elegido no existe.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha no es válida.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required' => 'Elegí una hora.',
            'hora.in' => 'Elegí una hora de la lista.',
            'servicio.required' => 'Elegí un servicio.',
            'servicio.in' => 'Elegí un servicio de la lista.',
            'notas.max' => 'Las notas no pueden tener más de 1000 caracteres.',
        ];
    }
}
