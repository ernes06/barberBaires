<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

/**
 * Mismas reglas y mensajes que StoreClienteRequest, pero el email
 * puede repetirse con el del cliente que se está editando.
 */
class UpdateClienteRequest extends StoreClienteRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['email'] = [
            'nullable',
            'email',
            'max:255',
            Rule::unique('clientes', 'email')->ignore($this->route('cliente')),
        ];

        return $rules;
    }
}
