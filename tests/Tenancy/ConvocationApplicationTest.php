<?php

use App\Actions\AssessmentTemplates\TemplateCatalog;
use App\Actions\Organizations\ProvisionOrganization;
use App\Enums\TeamRole;
use App\Models\Application;
use App\Models\AssessmentAssignment;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentTemplate;
use App\Models\Candidate;
use App\Models\Convocation;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TenancyTestCase;

uses(TenancyTestCase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

afterEach(function (): void {
    tenancy()->end();

    foreach (Organization::all() as $organization) {
        $database = $organization->database()->getName();
        if (! preg_match('/^rvt_tenancy_testing_[a-f0-9-]{36}$/D', $database)) {
            throw new RuntimeException('Se rechazó limpiar una base ajena a la prueba.');
        }
        $organization->database()->manager()->deleteDatabase($organization);
    }
});

function convocationOrganizationFixture(): array
{
    $owner = User::factory()->create();
    $team = Team::factory()->create();
    $team->members()->attach($owner, ['role' => TeamRole::Owner->value]);
    $organization = app(ProvisionOrganization::class)->handle($team);

    return [$owner, $team, $organization];
}

test('an organization can open convocation details without colliding with public URLs', function (): void {
    [$owner, $team, $organization] = convocationOrganizationFixture();
    $convocation = $organization->run(fn (): Convocation => Convocation::query()->create([
        'title' => 'Convocatoria visible',
        'public_slug' => 'convocatoria-visible-test',
        'description' => 'Detalle para probar la vista interna.',
        'status' => 'open',
        'created_by' => $owner->id,
    ]));

    $this->actingAs($owner)
        ->get(route('convocations.show', ['current_team' => $team, 'convocation' => $convocation->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('convocations/Show')
            ->where('convocation.title', 'Convocatoria visible')
            ->where('convocation.description', 'Detalle para probar la vista interna.'));

    expect(route('convocations.public', ['team' => $team, 'slug' => $convocation->public_slug]))
        ->toContain('/'.$team->slug.'/convocatorias/'.$convocation->public_slug);
});

test('a candidate can apply and save and submit an assigned assessment', function (): void {
    [$owner, $team, $organization] = convocationOrganizationFixture();
    $candidateAccount = User::factory()->create(['is_candidate' => true]);
    $candidate = $organization->run(function () use ($candidateAccount): Candidate {
        $candidate = Candidate::query()->create(['name' => $candidateAccount->name, 'email' => $candidateAccount->email]);
        DB::connection('tenant')->table('candidate_registrations')->insert([
            'candidate_id' => $candidate->id,
            'user_id' => $candidateAccount->id,
            'consented_at' => now(),
        ]);

        return $candidate;
    });
    $convocation = $organization->run(function () use ($owner): Convocation {
        $convocation = Convocation::query()->create([
            'title' => 'Analista de operaciones',
            'public_slug' => 'analista-operaciones-test',
            'description' => 'Descripción de prueba.',
            'status' => 'open',
            'created_by' => $owner->id,
        ]);
        $convocation->assessments()->create([
            'name' => 'Cuestionario de conocimientos',
            'form_data' => [[
                'type' => 'radio-group',
                'name' => 'respuesta_clave',
                'label' => 'Selecciona una opción',
                'required' => true,
                'values' => [['label' => 'A', 'value' => 'a'], ['label' => 'B', 'value' => 'b']],
            ]],
            'position' => 1,
        ]);

        return $convocation;
    });

    $this->actingAs($owner)
        ->get(route('convocations.index', ['current_team' => $team]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Index'));

    $this->actingAs($owner)
        ->get(route('convocations.create', ['current_team' => $team]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Create'));

    $this->actingAs($candidateAccount)
        ->get(route('convocations.public', ['team' => $team, 'slug' => $convocation->public_slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Public'));

    $this->actingAs($candidateAccount)
        ->post(route('convocations.apply.start', ['team' => $team, 'slug' => $convocation->public_slug]))
        ->assertRedirect();

    $application = $organization->run(fn (): Application => Application::query()->where('candidate_id', $candidate->id)->firstOrFail());
    $assignment = $organization->run(fn (): AssessmentAssignment => AssessmentAssignment::query()->where('application_id', $application->id)->firstOrFail());

    $this->actingAs($candidateAccount)
        ->get(route('convocations.assessment.show', ['team' => $team, 'application' => $application->id, 'assignment' => $assignment->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Assessment')->where('title', 'Cuestionario de conocimientos'));

    $this->actingAs($candidateAccount)
        ->put(route('convocations.assessment.save', ['team' => $team, 'application' => $application->id, 'assignment' => $assignment->id]), [
            'responses' => ['respuesta_clave' => 'a'],
        ])
        ->assertRedirect();

    $this->actingAs($candidateAccount)
        ->post(route('convocations.assessment.finish', ['team' => $team, 'application' => $application->id, 'assignment' => $assignment->id]))
        ->assertRedirect();

    expect($organization->run(fn (): string => AssessmentAttempt::query()->whereHas('assignment', fn ($query) => $query->whereKey($assignment->id))->value('status')))->toBe('submitted');
    expect($organization->run(fn (): string => Application::query()->findOrFail($application->id)->status))->toBe('submitted');
});

test('candidate cannot access another candidate application assessment', function (): void {
    [$owner, $team, $organization] = convocationOrganizationFixture();
    $candidateAccount = User::factory()->create(['is_candidate' => true]);
    $otherAccount = User::factory()->create(['is_candidate' => true]);
    $application = $organization->run(function () use ($candidateAccount, $owner): array {
        $candidate = Candidate::query()->create(['name' => $candidateAccount->name, 'email' => $candidateAccount->email]);
        DB::connection('tenant')->table('candidate_registrations')->insert(['candidate_id' => $candidate->id, 'user_id' => $candidateAccount->id, 'consented_at' => now()]);
        $convocation = Convocation::query()->create(['title' => 'Cargo de prueba', 'public_slug' => 'cargo-prueba', 'description' => 'Descripción', 'status' => 'open', 'created_by' => $owner->id]);
        $assessment = $convocation->assessments()->create(['name' => 'Evaluación', 'form_data' => [], 'position' => 1]);
        $application = $convocation->applications()->create(['candidate_id' => $candidate->id, 'status' => 'in_progress', 'source' => 'test']);
        $assignment = $application->assignments()->create(['convocation_assessment_id' => $assessment->id]);

        return [$application->id, $assignment->id];
    });

    $this->actingAs($otherAccount)
        ->get(route('convocations.assessment.show', ['team' => $team, 'application' => $application[0], 'assignment' => $application[1]]))
        ->assertNotFound();
});

test('organization templates must be published before a convocation can use them', function (): void {
    [$owner, $team, $organization] = convocationOrganizationFixture();
    $template = $organization->run(fn (): AssessmentTemplate => AssessmentTemplate::query()->create([
        'name' => 'Plantilla de razonamiento',
        'form_data' => [['type' => 'text', 'name' => 'respuesta', 'label' => 'Respuesta', 'required' => true]],
        'created_by' => $owner->id,
    ]));

    $this->actingAs($owner)
        ->get(route('convocations.create', ['current_team' => $team]))
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Create')->has('templates', app(TemplateCatalog::class)->all()->count()));

    $this->actingAs($owner)
        ->post(route('assessment-templates.publish', ['current_team' => $team, 'template' => $template->id]))
        ->assertRedirect(route('assessment-templates.index', ['current_team' => $team]));

    expect($organization->run(fn (): string => AssessmentTemplate::query()->findOrFail($template->id)->status))->toBe('published');

    $this->actingAs($owner)
        ->get(route('convocations.create', ['current_team' => $team]))
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Create')->has('templates', app(TemplateCatalog::class)->all()->count() + 1)->where('templates.'.app(TemplateCatalog::class)->all()->count().'.value', 'saved:'.$template->id));
});

test('a template edit saves its new name and form data', function (): void {
    [$owner, $team, $organization] = convocationOrganizationFixture();
    $source = app(TemplateCatalog::class)->find('estilos_comportamiento_laboral');
    $template = $organization->run(fn (): AssessmentTemplate => AssessmentTemplate::query()->create([
        'name' => 'Plantilla original',
        'form_data' => $source['formData'],
        'created_by' => $owner->id,
    ]));
    $updatedForm = [
        ['type' => 'header', 'subtype' => 'h2', 'label' => 'Título del formulario'],
        ['type' => 'paragraph', 'subtype' => 'p', 'label' => 'Instrucciones para responder'],
        [
            'type' => 'text',
            'subtype' => 'email',
            'name' => 'respuesta_actualizada',
            'label' => 'Pregunta actualizada',
            'required' => true,
        ],
    ];

    $this->actingAs($owner)
        ->put(route('assessment-templates.update', ['current_team' => $team, 'template' => $template->id]), [
            'name' => 'Plantilla guardada desde edición',
            'formData' => $updatedForm,
        ])
        ->assertRedirect(route('assessment-templates.edit', ['current_team' => $team, 'template' => $template->id]))
        ->assertSessionHasNoErrors();

    $saved = $organization->run(fn (): AssessmentTemplate => AssessmentTemplate::query()->findOrFail($template->id));
    expect($saved->name)->toBe('Plantilla guardada desde edición')
        ->and($saved->form_data[0]['subtype'])->toBe('h2')
        ->and($saved->form_data[1]['subtype'])->toBe('p')
        ->and($saved->form_data[2]['label'])->toBe('Pregunta actualizada')
        ->and($saved->form_data[2]['subtype'])->toBe('email')
        ->and($saved->form_data[2]['name'])->toBe('respuesta_actualizada');
});

test('a draft convocation becomes publicly accessible after explicit publication', function (): void {
    [$owner, $team, $organization] = convocationOrganizationFixture();
    $convocation = $organization->run(function () use ($owner): Convocation {
        $item = Convocation::query()->create([
            'title' => 'Analista de selección',
            'public_slug' => 'analista-seleccion-publicacion',
            'description' => 'Convocatoria de prueba.',
            'status' => 'draft',
            'created_by' => $owner->id,
        ]);

        return $item;
    });

    $this->get(route('convocations.public', ['team' => $team, 'slug' => $convocation->public_slug]))
        ->assertNotFound();

    $this->actingAs($owner)
        ->post(route('convocations.publish', ['current_team' => $team, 'convocation' => $convocation->id]))
        ->assertSessionHasErrors('publication');

    expect($organization->run(fn (): string => Convocation::query()->findOrFail($convocation->id)->status))->toBe('draft');

    $organization->run(fn () => Convocation::query()->findOrFail($convocation->id)->assessments()->create([
        'name' => 'Evaluación inicial',
        'form_data' => [['type' => 'text']],
        'position' => 1,
    ]));

    $this->actingAs($owner)
        ->post(route('convocations.publish', ['current_team' => $team, 'convocation' => $convocation->id]))
        ->assertRedirect(route('convocations.show', ['current_team' => $team, 'convocation' => $convocation->id]));

    expect($organization->run(fn (): string => Convocation::query()->findOrFail($convocation->id)->status))->toBe('open');

    $this->get(route('convocations.public', ['team' => $team, 'slug' => $convocation->public_slug]))
        ->assertInertia(fn (Assert $page) => $page->component('convocations/Public')->where('title', 'Analista de selección'));
});
