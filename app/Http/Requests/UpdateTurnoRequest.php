<?php

namespace App\Http\Requests;

/**
 * Mismas reglas y mensajes que StoreTurnoRequest, pero al buscar
 * turnos superpuestos ignora el turno que se está editando.
 */
class UpdateTurnoRequest extends StoreTurnoRequest
{
    protected function horaLibre()
    {
        return parent::horaLibre()->ignore($this->route('turno'));
    }
}
