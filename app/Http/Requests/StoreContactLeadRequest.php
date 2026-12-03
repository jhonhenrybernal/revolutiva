<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactLeadRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            // Celular colombiano: 10 dígitos que empiezan por 3 (el +57 se muestra fijo en el formulario).
            'phone' => ['required', 'string', 'regex:/^3\d{9}$/'],
            // Ley 1581 de 2012: autorización expresa para el tratamiento de datos personales.
            'data_consent' => ['accepted'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Revisa que el correo esté bien escrito.',
            'phone.required' => 'Escribe tu celular.',
            'phone.regex' => 'El celular debe tener 10 dígitos y empezar por 3.',
            'data_consent.accepted' => 'Necesitamos tu autorización para contactarte.',
        ];
    }
}
