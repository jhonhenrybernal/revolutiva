<?php

namespace App\Http\Requests\AssessmentTemplates;

use App\Enums\TeamRole;
use App\Models\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateAssessmentTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $team = $this->route('current_team');

        return $team instanceof Team
            && $this->user()?->teamRole($team)?->isAtLeast(TeamRole::Admin) === true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:160'],
            'formData' => ['present', 'array', 'max:100'],
            'formData.*' => ['required', 'array'],
            'formData.*.type' => ['required', 'string', Rule::in([
                'header', 'paragraph', 'text', 'textarea', 'number', 'date', 'select', 'radio-group', 'checkbox-group',
            ])],
            'formData.*.label' => ['required', 'string', 'max:500'],
            'formData.*.name' => ['nullable', 'string', 'alpha_dash', 'max:100'],
            'formData.*.required' => ['sometimes', 'boolean'],
            'formData.*.subtype' => ['sometimes', 'string', 'max:32'],
            'formData.*.placeholder' => ['sometimes', 'string', 'max:255'],
            'formData.*.description' => ['sometimes', 'string', 'max:500'],
            'formData.*.values' => ['sometimes', 'array', 'max:30'],
            'formData.*.values.*' => ['required', 'array'],
            'formData.*.values.*.label' => ['required', 'string', 'max:255'],
            'formData.*.values.*.value' => ['required', 'string', 'max:255'],
            'formData.*.values.*.selected' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array<int, \Closure(Validator): void> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $fieldNames = [];
            $choiceTypes = ['select', 'radio-group', 'checkbox-group'];
            $answerTypes = [...$choiceTypes, 'text', 'textarea', 'number', 'date'];

            foreach ($this->input('formData', []) as $index => $field) {
                $type = $field['type'];

                $allowedSubtypes = match ($type) {
                    'header' => ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
                    'paragraph' => ['p'],
                    'text' => ['text', 'email', 'tel', 'url'],
                    default => [],
                };

                if (isset($field['subtype']) && ! in_array($field['subtype'], $allowedSubtypes, true)) {
                    $validator->errors()->add("formData.{$index}.subtype", 'El subtipo no corresponde al tipo de campo.');
                }

                if (in_array($type, $answerTypes, true) && blank($field['name'] ?? null)) {
                    $validator->errors()->add("formData.{$index}.name", 'Cada pregunta debe tener un nombre interno.');
                }

                if (in_array($type, $choiceTypes, true)) {
                    $values = $field['values'] ?? [];

                    if (count($values) < 2) {
                        $validator->errors()->add("formData.{$index}.values", 'Agrega al menos dos opciones.');
                    }

                    $optionValues = array_map(fn (array $value): string => mb_strtolower($value['value']), $values);

                    if (count($optionValues) !== count(array_unique($optionValues))) {
                        $validator->errors()->add("formData.{$index}.values", 'Las opciones deben tener valores distintos.');
                    }
                }

                if (in_array($type, $answerTypes, true)) {
                    $name = mb_strtolower($field['name'] ?? '');

                    if (in_array($name, $fieldNames, true)) {
                        $validator->errors()->add("formData.{$index}.name", 'El nombre interno de cada pregunta debe ser único.');
                    }

                    $fieldNames[] = $name;
                }
            }
        }];
    }
}
