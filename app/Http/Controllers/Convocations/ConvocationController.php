<?php

namespace App\Http\Controllers\Convocations;

use App\Actions\AssessmentTemplates\TemplateCatalog;
use App\Enums\TeamRole;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AssessmentAssignment;
use App\Models\AssessmentResponse;
use App\Models\AssessmentTemplate;
use App\Models\Convocation;
use App\Models\ConvocationAssessment;
use App\Models\Organization;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ConvocationController extends Controller
{
    public function index(Team $current_team): Response
    {
        $organization = $this->organizationFor($current_team);

        return $organization->run(fn (): Response => Inertia::render('convocations/Index', [
            'convocations' => Convocation::query()->withCount('applications')->latest()->get()->map(fn (Convocation $item): array => [
                'id' => $item->id, 'title' => $item->title, 'status' => $item->status,
                'closesAt' => $item->closes_at?->format('Y-m-d'), 'applicationCount' => $item->applications_count,
                'publicUrl' => route('convocations.public', [$current_team->slug, $item->public_slug]),
            ]),
            'team' => $current_team->slug,
        ]));
    }

    public function create(Team $current_team, TemplateCatalog $catalog): Response
    {
        return $this->organizationFor($current_team)->run(fn (): Response => Inertia::render('convocations/Create', [
            'team' => $current_team->slug,
            'templates' => collect($catalog->all())->map(fn (array $item): array => ['value' => 'base:'.$item['id'], 'label' => 'Base: '.$item['name']])
                ->concat(AssessmentTemplate::query()->where('status', 'published')->orderBy('name')->get()->map(fn (AssessmentTemplate $item): array => ['value' => 'saved:'.$item->id, 'label' => 'Organización: '.$item->name]))->values(),
        ]));
    }

    public function store(Request $request, Team $current_team, TemplateCatalog $catalog): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'], 'description' => ['required', 'string', 'max:10000'],
            'area' => ['nullable', 'string', 'max:120'], 'location' => ['nullable', 'string', 'max:180'],
            'work_mode' => ['nullable', 'string', 'max:40'], 'contract_type' => ['nullable', 'string', 'max:80'],
            'seniority' => ['nullable', 'string', 'max:80'], 'requirements' => ['nullable', 'string', 'max:10000'],
            'closes_at' => ['nullable', 'date', 'after_or_equal:today'], 'status' => ['required', 'in:draft,open'],
            'templates' => ['array'], 'templates.*' => ['string', 'max:120'],
        ]);
        $organization = $this->organizationFor($current_team);

        $convocation = $organization->run(function () use ($data, $request, $catalog): Convocation {
            return DB::connection('tenant')->transaction(function () use ($data, $request, $catalog): Convocation {
                $item = Convocation::query()->create([
                    ...Arr::only($data, ['title', 'description', 'area', 'location', 'work_mode', 'contract_type', 'seniority', 'requirements', 'status', 'closes_at']),
                    'public_slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(7)),
                    'created_by' => $request->user()->id,
                ]);

                foreach ($data['templates'] ?? [] as $position => $source) {
                    if (str_starts_with($source, 'base:')) {
                        $template = $catalog->find(substr($source, 5));
                        $payload = ['name' => $template['name'], 'form_data' => $template['formData'], 'source_template_key' => $template['id'], 'source_template_name' => $template['name']];
                    } elseif (preg_match('/^saved:(\d+)$/', $source, $matches)) {
                        $template = AssessmentTemplate::query()->where('status', 'published')->findOrFail((int) $matches[1]);
                        $payload = ['name' => $template->name, 'form_data' => $template->form_data, 'source_template_id' => $template->id, 'source_template_name' => $template->name];
                    } else {
                        throw ValidationException::withMessages(['templates' => 'Una plantilla seleccionada no es válida.']);
                    }
                    $item->assessments()->create([...$payload, 'position' => $position + 1]);
                }

                return $item;
            });
        });

        return to_route('convocations.show', [$current_team, $convocation->id]);
    }

    public function show(Team $current_team, int $convocation): Response
    {
        $organization = $this->organizationFor($current_team);

        return $organization->run(function () use ($current_team, $convocation): Response {
            $item = Convocation::query()->with(['assessments', 'applications.candidate'])->withCount('applications')->findOrFail($convocation);

            return Inertia::render('convocations/Show', [
                'team' => $current_team->slug,
                'convocation' => [
                    'id' => $item->id, 'title' => $item->title, 'description' => $item->description, 'area' => $item->area,
                    'location' => $item->location, 'workMode' => $item->work_mode, 'contractType' => $item->contract_type,
                    'seniority' => $item->seniority, 'requirements' => $item->requirements, 'status' => $item->status,
                    'closesAt' => $item->closes_at?->format('d/m/Y'), 'applicationCount' => $item->applications_count,
                    'publicUrl' => route('convocations.public', [$current_team->slug, $item->public_slug]),
                    'assessments' => $item->assessments->map(fn (ConvocationAssessment $a): array => ['id' => $a->id, 'name' => $a->name, 'fieldCount' => count($a->form_data)]),
                    'applications' => $item->applications->map(fn (Application $a): array => ['id' => $a->id, 'candidate' => $a->candidate->name, 'email' => $a->candidate->email, 'status' => $a->status, 'appliedAt' => $a->applied_at?->format('d/m/Y H:i')]),
                ],
            ]);
        });
    }

    public function publish(Request $request, Team $current_team, int $convocation): RedirectResponse
    {
        abort_unless($request->user()?->teamRole($current_team)?->isAtLeast(TeamRole::Admin), 403);
        $organization = $this->organizationFor($current_team);

        $organization->run(function () use ($convocation): void {
            $item = Convocation::query()->withCount('assessments')->findOrFail($convocation);
            if ($item->status === 'open') {
                throw ValidationException::withMessages(['publication' => 'La convocatoria ya está publicada.']);
            }
            if ($item->assessments_count === 0) {
                throw ValidationException::withMessages(['publication' => 'Asigna al menos una evaluación antes de publicar la convocatoria.']);
            }
            if ($item->closes_at?->isBefore(now()->startOfDay())) {
                throw ValidationException::withMessages(['publication' => 'La fecha de cierre ya pasó. Actualiza la convocatoria antes de publicarla.']);
            }

            $item->update(['status' => 'open', 'opens_at' => now()]);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Convocatoria publicada. El enlace público ya está activo.']);

        return to_route('convocations.show', [$current_team, $convocation]);
    }

    public function public(Team $team, string $slug): Response
    {
        $organization = $this->organizationFor($team);
        abort_unless($organization->status === 'ready', 404);

        return $organization->run(function () use ($organization, $team, $slug): Response {
            $item = Convocation::query()->where('public_slug', $slug)->where('status', 'open')->firstOrFail();
            abort_if($item->closes_at?->isBefore(now()->startOfDay()), 404);

            return Inertia::render('convocations/Public', [
                'team' => $team->slug, 'title' => $item->title, 'description' => $item->description,
                'area' => $item->area, 'location' => $item->location, 'workMode' => $item->work_mode,
                'contractType' => $item->contract_type, 'seniority' => $item->seniority, 'requirements' => $item->requirements,
                'applyUrl' => route('convocations.apply.show', [$team->slug, $item->public_slug]),
                'registerUrl' => URL::signedRoute('candidate.entry', [
                    'organization' => $organization->getRouteKey(),
                    'continue_team' => $team->slug,
                    'continue_convocation' => $item->public_slug,
                ], absolute: false),
            ]);
        });
    }

    public function applyShow(Request $request, Team $team, string $slug): Response|RedirectResponse
    {
        abort_unless($request->user()?->hasVerifiedEmail(), 403);
        $organization = $this->organizationFor($team);

        return $organization->run(function () use ($request, $team, $slug): Response|RedirectResponse {
            $item = Convocation::query()->where('public_slug', $slug)->where('status', 'open')->firstOrFail();
            $candidateId = DB::connection('tenant')->table('candidate_registrations')->where('user_id', $request->user()->id)->value('candidate_id');
            if (! $candidateId) {
                return redirect()->to(URL::signedRoute('candidate.entry', [
                    'organization' => $organization->getRouteKey(),
                    'continue_team' => $team->slug,
                    'continue_convocation' => $slug,
                ], absolute: false));
            }
            $application = Application::query()->with('assignments.assessment')->where('candidate_id', $candidateId)->where('convocation_id', $item->id)->first();

            return Inertia::render('convocations/Apply', [
                'team' => $team->slug, 'slug' => $item->public_slug, 'title' => $item->title,
                'applicationId' => $application?->id,
                'assignments' => $application?->assignments->map(fn (AssessmentAssignment $a): array => ['id' => $a->id, 'name' => $a->assessment->name, 'status' => $a->status]),
                'startUrl' => route('convocations.apply.start', [$team->slug, $item->public_slug]),
            ]);
        });
    }

    public function apply(Request $request, Team $team, string $slug): RedirectResponse
    {
        abort_unless($request->user()?->hasVerifiedEmail(), 403);
        $organization = $this->organizationFor($team);

        $application = $organization->run(function () use ($request, $slug): Application {
            return DB::connection('tenant')->transaction(function () use ($request, $slug): Application {
                $item = Convocation::query()->where('public_slug', $slug)->where('status', 'open')->firstOrFail();
                $candidateId = DB::connection('tenant')->table('candidate_registrations')->where('user_id', $request->user()->id)->value('candidate_id');
                abort_unless($candidateId, 403);
                $application = Application::query()->firstOrCreate(
                    ['candidate_id' => $candidateId, 'convocation_id' => $item->id],
                    ['status' => 'in_progress', 'source' => 'public_link', 'consented_at' => now()],
                );

                foreach ($item->assessments as $assessment) {
                    AssessmentAssignment::query()->firstOrCreate(['application_id' => $application->id, 'convocation_assessment_id' => $assessment->id]);
                }

                return $application;
            });
        });

        $first = $organization->run(fn () => AssessmentAssignment::query()->where('application_id', $application->id)->where('status', '!=', 'submitted')->orderBy('id')->value('id'));

        return $first
            ? to_route('convocations.assessment.show', [$team->slug, $application->id, $first])
            : to_route('convocations.apply.show', [$team->slug, $slug]);
    }

    public function assessmentShow(Request $request, Team $team, int $application, int $assignment): Response
    {
        abort_unless($request->user()?->hasVerifiedEmail(), 403);
        $organization = $this->organizationFor($team);

        return $organization->run(function () use ($request, $team, $application, $assignment): Response {
            $candidateId = DB::connection('tenant')->table('candidate_registrations')->where('user_id', $request->user()->id)->value('candidate_id');
            $assignmentModel = AssessmentAssignment::query()->with(['application', 'assessment', 'attempts.responses'])->whereKey($assignment)->where('application_id', $application)->firstOrFail();
            abort_unless((int) $assignmentModel->application->candidate_id === (int) $candidateId, 404);
            abort_if($assignmentModel->status === 'submitted', 409);
            $attempt = $assignmentModel->attempts->firstWhere('status', 'in_progress');
            if (! $attempt) {
                $attempt = $assignmentModel->attempts()->create(['status' => 'in_progress', 'started_at' => now()]);
            }
            $assignmentModel->update(['status' => 'in_progress', 'started_at' => $assignmentModel->started_at ?? now()]);

            return Inertia::render('convocations/Assessment', [
                'team' => $team->slug, 'applicationId' => $application, 'assignmentId' => $assignment,
                'title' => $assignmentModel->assessment->name,
                'formData' => $assignmentModel->assessment->form_data,
                'responses' => $attempt->responses->pluck('response', 'field_name'),
                'saveUrl' => route('convocations.assessment.save', [$team->slug, $application, $assignment]),
                'finishUrl' => route('convocations.assessment.finish', [$team->slug, $application, $assignment]),
                'returnUrl' => route('convocations.apply.show', [$team->slug, $assignmentModel->application->convocation->public_slug]),
            ]);
        });
    }

    public function saveAssessment(Request $request, Team $team, int $application, int $assignment): RedirectResponse
    {
        abort_unless($request->user()?->hasVerifiedEmail(), 403);
        $values = $request->validate(['responses' => ['required', 'array'], 'responses.*' => ['nullable']])['responses'];
        $organization = $this->organizationFor($team);

        $organization->run(function () use ($request, $application, $assignment, $values): void {
            $candidateId = DB::connection('tenant')->table('candidate_registrations')->where('user_id', $request->user()->id)->value('candidate_id');
            $model = AssessmentAssignment::query()->with('application')->whereKey($assignment)->where('application_id', $application)->firstOrFail();
            abort_unless((int) $model->application->candidate_id === (int) $candidateId, 404);
            abort_if($model->status === 'submitted', 409);
            $attempt = $model->attempts()->where('status', 'in_progress')->latest('id')->firstOrFail();
            $fields = collect($model->assessment->form_data)->filter(fn (array $field): bool => filled($field['name'] ?? null))->keyBy('name');
            foreach ($values as $field => $response) {
                abort_unless($fields->has($field), 422);
                $definition = $fields->get($field);
                if (in_array($definition['type'] ?? '', ['select', 'radio-group', 'checkbox-group'], true)) {
                    $allowed = collect($definition['values'] ?? [])->pluck('value')->all();
                    $selected = is_array($response) ? $response : [$response];
                    abort_unless(collect($selected)->every(fn ($value): bool => in_array($value, $allowed, true)), 422);
                    abort_unless(($definition['type'] ?? '') === 'checkbox-group' || count($selected) <= 1, 422);
                }
                AssessmentResponse::query()->updateOrCreate(['assessment_attempt_id' => $attempt->id, 'field_name' => $field], ['response' => ['value' => $response]]);
            }
        });

        return back()->with('success', 'Respuestas guardadas.');
    }

    public function finishAssessment(Request $request, Team $team, int $application, int $assignment): RedirectResponse
    {
        abort_unless($request->user()?->hasVerifiedEmail(), 403);
        $organization = $this->organizationFor($team);
        $next = $organization->run(function () use ($request, $application, $assignment): ?int {
            return DB::connection('tenant')->transaction(function () use ($request, $application, $assignment): ?int {
                $candidateId = DB::connection('tenant')->table('candidate_registrations')->where('user_id', $request->user()->id)->value('candidate_id');
                $model = AssessmentAssignment::query()->with('application')->whereKey($assignment)->where('application_id', $application)->firstOrFail();
                abort_unless((int) $model->application->candidate_id === (int) $candidateId, 404);
                $attempt = $model->attempts()->where('status', 'in_progress')->latest('id')->firstOrFail();
                $fields = collect($model->assessment->form_data);
                $responses = $attempt->responses()->pluck('response', 'field_name');
                foreach ($fields->where('required', true) as $field) {
                    $value = data_get($responses->get($field['name'] ?? ''), 'value');
                    if ($value === null || $value === '' || $value === []) {
                        throw ValidationException::withMessages(['responses.'.($field['name'] ?? 'formulario') => 'Responde las preguntas obligatorias antes de enviar.']);
                    }
                }
                $attempt->update(['status' => 'submitted', 'submitted_at' => now()]);
                $model->update(['status' => 'submitted', 'submitted_at' => now()]);
                $next = AssessmentAssignment::query()->where('application_id', $application)->where('status', '!=', 'submitted')->orderBy('id')->value('id');
                if (! $next) {
                    Application::query()->whereKey($application)->update(['status' => 'submitted']);
                }

                return $next;
            });
        });

        $slug = $organization->run(fn (): string => Application::query()->findOrFail($application)->convocation->public_slug);

        return $next
            ? to_route('convocations.assessment.show', [$team->slug, $application, $next])
            : to_route('convocations.apply.show', [$team->slug, $slug]);
    }

    private function organizationFor(Team $team): Organization
    {
        return Organization::query()->where('team_id', $team->id)->where('status', 'ready')->firstOrFail();
    }
}
