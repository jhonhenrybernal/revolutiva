<?php

namespace App\Http\Controllers\AssessmentTemplates;

use App\Actions\AssessmentTemplates\TemplateCatalog;
use App\Enums\TeamRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssessmentTemplates\StoreAssessmentTemplateRequest;
use App\Http\Requests\AssessmentTemplates\UpdateAssessmentTemplateRequest;
use App\Models\AssessmentTemplate;
use App\Models\Organization;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AssessmentTemplateController extends Controller
{
    public function index(Team $current_team, TemplateCatalog $catalog): Response
    {
        $organization = $this->organizationFor($current_team);

        return $organization->run(function () use ($catalog): Response {
            $templates = AssessmentTemplate::query()
                ->latest('updated_at')
                ->get()
                ->map(fn (AssessmentTemplate $template): array => [
                    'id' => $template->id,
                    'name' => $template->name,
                    'sourceName' => $template->source_template_name,
                    'fieldCount' => count($template->form_data),
                    'status' => $template->status,
                    'updatedAt' => $template->updated_at?->format('d/m/Y H:i'),
                ])
                ->values();

            return Inertia::render('assessment-templates/Index', [
                'templates' => $templates,
                'baseTemplates' => $catalog->all()->map(fn (array $template): array => [
                    'key' => $template['id'],
                    'name' => $template['name'],
                    'jobFamily' => $template['jobFamily'],
                    'reviewStatus' => $template['reviewStatus'],
                    'fieldCount' => count($template['formData']),
                ])->values(),
            ]);
        });
    }

    public function create(Request $request, Team $current_team, TemplateCatalog $catalog): Response
    {
        $organization = $this->organizationFor($current_team);

        return $organization->run(function () use ($request, $catalog): Response {
            $sources = collect([[
                'value' => 'blank',
                'label' => 'Empezar desde cero',
            ]])
                ->concat($catalog->all()->map(fn (array $template): array => [
                    'value' => 'base:'.$template['id'],
                    'label' => 'Base: '.$template['name'],
                ]))
                ->concat(AssessmentTemplate::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (AssessmentTemplate $template): array => [
                        'value' => 'saved:'.$template->id,
                        'label' => 'Mi plantilla: '.$template->name,
                    ]))
                ->values();

            $requestedSource = $request->query('source', 'blank');
            $initialSource = $sources->contains(fn (array $source): bool => $source['value'] === $requestedSource)
                ? $requestedSource
                : 'blank';

            return Inertia::render('assessment-templates/Create', [
                'sources' => $sources,
                'initialSource' => $initialSource,
            ]);
        });
    }

    public function store(StoreAssessmentTemplateRequest $request, Team $current_team, TemplateCatalog $catalog): RedirectResponse
    {
        $organization = $this->organizationFor($current_team);
        $name = trim($request->validated('name'));
        $source = $request->validated('source');

        $template = $organization->run(function () use ($catalog, $name, $request, $source): AssessmentTemplate {
            $existingName = AssessmentTemplate::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->exists();

            if ($existingName) {
                throw ValidationException::withMessages(['name' => 'Ya existe una plantilla con ese nombre en esta organización.']);
            }

            $formData = [];
            $sourceTemplateKey = null;
            $sourceTemplateId = null;
            $sourceTemplateName = null;

            if (str_starts_with($source, 'base:')) {
                $sourceTemplate = $catalog->find(substr($source, 5));
                $formData = $sourceTemplate['formData'];
                $sourceTemplateKey = $sourceTemplate['id'];
                $sourceTemplateName = $sourceTemplate['name'];
            } elseif (str_starts_with($source, 'saved:')) {
                $sourceTemplateId = (int) substr($source, 6);
                $sourceTemplate = AssessmentTemplate::query()->findOrFail($sourceTemplateId);
                $formData = $sourceTemplate->form_data;
                $sourceTemplateName = $sourceTemplate->name;
            }

            return AssessmentTemplate::query()->create([
                'name' => $name,
                'form_data' => $formData,
                'source_template_key' => $sourceTemplateKey,
                'source_template_id' => $sourceTemplateId,
                'source_template_name' => $sourceTemplateName,
                'created_by' => $request->user()->id,
            ]);
        });

        return to_route('assessment-templates.edit', [$current_team, $template->id]);
    }

    public function edit(Team $current_team, int $template): Response
    {
        $organization = $this->organizationFor($current_team);

        return $organization->run(function () use ($template): Response {
            $assessmentTemplate = AssessmentTemplate::query()->findOrFail($template);

            return Inertia::render('assessment-templates/Edit', [
                'template' => [
                    'id' => $assessmentTemplate->id,
                    'name' => $assessmentTemplate->name,
                    'sourceName' => $assessmentTemplate->source_template_name,
                    'formData' => $assessmentTemplate->form_data,
                    'status' => $assessmentTemplate->status,
                ],
            ]);
        });
    }

    public function update(UpdateAssessmentTemplateRequest $request, Team $current_team, int $template): RedirectResponse
    {
        $organization = $this->organizationFor($current_team);
        $validated = $request->validated();
        $name = trim($validated['name']);
        $formData = $this->normalizeFormData($validated['formData']);

        $organization->run(function () use ($name, $formData, $template): void {
            $assessmentTemplate = AssessmentTemplate::query()->findOrFail($template);

            $duplicateName = AssessmentTemplate::query()
                ->where('id', '!=', $assessmentTemplate->id)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->exists();

            if ($duplicateName) {
                throw ValidationException::withMessages(['name' => 'Ya existe una plantilla con ese nombre en esta organización.']);
            }

            $assessmentTemplate->update([
                'name' => $name,
                'form_data' => $formData,
            ]);
        });

        return to_route('assessment-templates.edit', [$current_team, $template]);
    }

    public function destroy(Request $request, Team $current_team, int $template): RedirectResponse
    {
        abort_unless($request->user()?->teamRole($current_team)?->isAtLeast(TeamRole::Admin), 403);
        $organization = $this->organizationFor($current_team);
        $organization->run(fn () => AssessmentTemplate::query()->findOrFail($template)->delete());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Plantilla eliminada.']);

        return to_route('assessment-templates.index', $current_team);
    }

    public function publish(Request $request, Team $current_team, int $template): RedirectResponse
    {
        abort_unless($request->user()?->teamRole($current_team)?->isAtLeast(TeamRole::Admin), 403);
        $organization = $this->organizationFor($current_team);

        $organization->run(function () use ($template): void {
            $assessmentTemplate = AssessmentTemplate::query()->findOrFail($template);
            if ($assessmentTemplate->status === 'published') {
                throw ValidationException::withMessages(['publication' => 'La plantilla ya está publicada.']);
            }
            if (count($assessmentTemplate->form_data) === 0) {
                throw ValidationException::withMessages(['publication' => 'Agrega al menos una pregunta antes de publicar la plantilla.']);
            }

            $assessmentTemplate->update(['status' => 'published']);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Plantilla publicada y disponible para nuevas convocatorias.']);

        return to_route('assessment-templates.index', $current_team);
    }

    private function organizationFor(Team $team): Organization
    {
        return Organization::query()
            ->where('team_id', $team->id)
            ->where('status', 'ready')
            ->firstOrFail();
    }

    /** @param array<int, array<string, mixed>> $formData
     * @return array<int, array<string, mixed>>
     */
    private function normalizeFormData(array $formData): array
    {
        return array_map(function (array $field): array {
            $normalized = Arr::only($field, ['type', 'label', 'name', 'required', 'subtype', 'placeholder', 'description']);
            $normalized['label'] = strip_tags(trim($normalized['label']));

            foreach (['name', 'subtype', 'placeholder', 'description'] as $attribute) {
                if (isset($normalized[$attribute])) {
                    $normalized[$attribute] = strip_tags(trim($normalized[$attribute]));
                }
            }

            if (in_array($normalized['type'], ['select', 'radio-group', 'checkbox-group'], true)) {
                $normalized['values'] = array_map(fn (array $value): array => [
                    'label' => strip_tags(trim($value['label'])),
                    'value' => strip_tags(trim($value['value'])),
                    ...(isset($value['selected']) ? ['selected' => (bool) $value['selected']] : []),
                ], $field['values'] ?? []);
            }

            return $normalized;
        }, $formData);
    }
}
