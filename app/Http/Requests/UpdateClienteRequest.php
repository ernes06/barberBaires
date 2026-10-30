<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;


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
