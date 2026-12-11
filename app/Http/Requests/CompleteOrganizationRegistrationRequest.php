<?php

namespace App\Http\Requests;

use App\Concerns\PasswordValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class CompleteOrganizationRegistrationRequest extends FormRequest
{
    use PasswordValidationRules;

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'password' => $this->passwordRules(),
            'password_confirmation' => ['required', 'same:password'],
        ];
    }
}
