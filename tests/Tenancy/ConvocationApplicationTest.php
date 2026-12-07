<?php

use App\Actions\Organizations\ProvisionOrganization;
use App\Enums\TeamRole;
use App\Models\Application;
use App\Models\AssessmentAssignment;
use App\Models\AssessmentAttempt;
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
