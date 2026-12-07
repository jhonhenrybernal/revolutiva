<?php

namespace App\Http\Requests\Candidates;

use App\Enums\TeamRole;
use App\Models\ExternalConnection;
use App\Models\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\RequiredIf;

class RegisterCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->attributes->get('external_connection') instanceof ExternalConnection) {
            return true;
        }

        $team = $this->route('current_team');

        return $team instanceof Team
            && $this->user()?->teamRole($team)?->isAtLeast(TeamRole::Admin) === true;
    }

    /** @return array<string, array<int, string|RequiredIf>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'external_id' => [Rule::requiredIf($this->attributes->has('external_connection')), 'nullable', 'string', 'max:128'],
            'organization_id' => ['prohibited'],
            'tenant_id' => ['prohibited'],
            'database' => ['prohibited'],
        ];
    }
}
