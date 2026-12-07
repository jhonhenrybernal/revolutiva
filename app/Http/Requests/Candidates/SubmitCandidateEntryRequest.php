<?php

namespace App\Http\Requests\Candidates;

use App\Concerns\PasswordValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class SubmitCandidateEntryRequest extends FormRequest
{
    use PasswordValidationRules;

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        if ($this->user()) {
            return ['consent' => ['accepted']];
        }

        return [
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => $this->passwordRules(),
        ];
    }
}
