<?php

use App\Actions\Candidates\RegisterCandidate;
use App\Actions\Organizations\ProvisionOrganization;
use App\Enums\TeamRole;
use App\Models\Candidate;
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

function candidateManagementOrganization(): array
{
    $owner = User::factory()->create();
    $team = Team::factory()->create();
    $team->members()->attach($owner, ['role' => TeamRole::Owner->value]);
    $organization = app(ProvisionOrganization::class)->handle($team);

    return [$owner, $team, $organization];
}

test('organization admins can list only their candidates and filter by registration completion', function (): void {
    [$owner, $team, $alpha] = candidateManagementOrganization();
    [, , $beta] = candidateManagementOrganization();

    $registered = app(RegisterCandidate::class)->handle($alpha, 'Ana Propia', 'ana@example.test');
    app(RegisterCandidate::class)->handle($alpha, 'Bruno Pendiente', 'bruno@example.test');
    app(RegisterCandidate::class)->handle($beta, 'Celia Otra', 'celia@example.test');

    $candidateAccount = User::factory()->create();
    $alpha->run(fn () => DB::connection('tenant')->table('candidate_registrations')->insert([
        'candidate_id' => $registered->getKey(),
        'user_id' => $candidateAccount->id,
        'consented_at' => now(),
    ]));

    $this->actingAs($owner)
        ->get(route('candidates.index', $team))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('candidates/Index')
            ->where('stats.total', 2)
            ->where('stats.complete', 1)
            ->where('stats.pending', 1)
            ->has('candidates.data', 2)
            ->where('candidates.data.0.name', 'Bruno Pendiente')
            ->where('candidates.data.0.registrationComplete', false)
            ->where('candidates.data.1.name', 'Ana Propia')
            ->where('candidates.data.1.registrationComplete', true)
            ->missing('candidates.data.2'));

    $this->actingAs($owner)
        ->get(route('candidates.index', ['current_team' => $team, 'registration' => 'complete']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('candidates.data', 1)
            ->where('candidates.data.0.name', 'Ana Propia'));

    $this->actingAs($owner)
        ->get(route('candidates.index', ['current_team' => $team, 'search' => 'bruno']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('candidates.data', 1)
            ->where('candidates.data.0.email', 'bruno@example.test'));
});

test('candidate detail is tenant scoped and unavailable to ordinary team members', function (): void {
    [$owner, $team, $alpha] = candidateManagementOrganization();
    [, $otherTeam, $beta] = candidateManagementOrganization();

    $ownCandidate = app(RegisterCandidate::class)->handle($alpha, 'Candidato Propio', 'own@example.test');
    app(RegisterCandidate::class)->handle($beta, 'Otro Uno', 'other-one@example.test');
    $otherCandidate = app(RegisterCandidate::class)->handle($beta, 'Otro Dos', 'other-two@example.test');

    $this->actingAs($owner)
        ->get(route('candidates.show', ['current_team' => $team, 'candidate' => $ownCandidate->getKey()]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('candidates/Show')
            ->where('candidate.name', 'Candidato Propio')
            ->where('candidate.email', 'own@example.test')
            ->where('candidate.registrationComplete', false));

    $this->actingAs($owner)
        ->get(route('candidates.show', ['current_team' => $team, 'candidate' => $otherCandidate->getKey()]))
        ->assertNotFound();

    $member = User::factory()->create();
    $team->members()->attach($member, ['role' => TeamRole::Member->value]);

    $this->actingAs($member)
        ->get(route('candidates.index', $team))
        ->assertForbidden();

    $this->actingAs($member)
        ->get(route('candidates.show', ['current_team' => $team, 'candidate' => $ownCandidate->getKey()]))
        ->assertForbidden();

    expect($beta->run(fn () => Candidate::count()))->toBe(2);
    expect(tenant())->toBeNull();
});
