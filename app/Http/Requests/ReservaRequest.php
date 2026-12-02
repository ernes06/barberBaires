<?php

namespace App\Http\Requests;

use App\Models\Barbero;
use App\Models\Turno;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * La reserva que hace un cliente desde el sitio público.
 * Si no elige barbero, se le asigna el primero que tenga libre ese horario.
 */
class ReservaRequest extends FormRequest
{
    // hasta cuántos días para adelante se puede reservar
    public const DIAS_ADELANTE = 60;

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
            'servicio' => ['required', Rule::in(array_keys(Turno::SERVICIOS))],
            'barbero_id' => ['nullable', 'exists:barberos,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(self::DIAS_ADELANTE)->format('Y-m-d')],
            'hora' => ['required', Rule::in(Turno::HORARIOS)],
            'nombre' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20', 'regex:/^[0-9 +()-]+$/'],
        ];
    }

    /**
     * Día abierto, hora que no pasó, que termine antes del cierre y que haya un barbero libre.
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
                    $validator->errors()->add('fecha', 'Ese día estamos cerrados. Abrimos de martes a sábado.');
                } elseif ($fecha->isToday() && $hora <= now()->format('H:i')) {
                    $validator->errors()->add('hora', 'Ese horario ya pasó. Elegí otro.');
                } elseif (Turno::minutos($hora) + $duracion > Turno::minutos(Turno::CIERRE)) {
                    $validator->errors()->add('hora', 'Con ese servicio no llegamos antes del cierre. Elegí un horario más temprano.');
                } elseif ($this->filled('barbero_id') && Turno::ocupado($fecha, $hora, $duracion, $this->input('barbero_id'))) {
                    $validator->errors()->add('hora', 'Ese horario ya está ocupado con ese barbero. Elegí otro.');
                } elseif (! $this->filled('barbero_id') && ! Barbero::primeroLibre($fecha, $hora, $duracion)) {
                    $validator->errors()->add('hora', 'Ese horario ya está ocupado. Elegí otro.');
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
            'servicio.required' => 'Elegí un servicio.',
            'servicio.in' => 'Elegí un servicio de la lista.',
            'barbero_id.exists' => 'Elegí un barbero de la lista.',
            'fecha.required' => 'Elegí un día.',
            'fecha.date' => 'El día no es válido.',
            'fecha.after_or_equal' => 'El día no puede ser anterior a hoy.',
            'fecha.before_or_equal' => 'Solo se puede reservar hasta '.self::DIAS_ADELANTE.' días para adelante.',
            'hora.required' => 'Elegí un horario.',
            'hora.in' => 'Elegí un horario de la lista.',
            'nombre.required' => 'Decinos tu nombre.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'whatsapp.required' => 'Dejanos tu WhatsApp para avisarte cualquier cambio.',
            'whatsapp.max' => 'El WhatsApp no puede tener más de 20 caracteres.',
            'whatsapp.regex' => 'El WhatsApp solo puede tener números, espacios y guiones.',
        ];
    }
}
