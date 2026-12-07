<?php

namespace App\Http\Requests\AssessmentTemplates;

use App\Enums\TeamRole;
use App\Models\Team;
use Illuminate\Foundation\Http\FormRequest;

class StoreAssessmentTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $team = $this->route('current_team');

        return $team instanceof Team
            && $this->user()?->teamRole($team)?->isAtLeast(TeamRole::Admin) === true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:160'],
            'source' => ['required', 'string', 'max:140', 'regex:/^(blank|base:[a-z0-9_-]+|saved:[1-9][0-9]*)$/'],
        ];
    }
}
