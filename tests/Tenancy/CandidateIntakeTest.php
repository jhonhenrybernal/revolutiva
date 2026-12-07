<?php

use App\Actions\Candidates\RegisterCandidate;
use App\Actions\Organizations\ProvisionOrganization;
use App\Enums\TeamRole;
use App\Jobs\RegisterCandidateJob;
use App\Models\Candidate;
use App\Models\ExternalConnection;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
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

function organizationFixture(): array
{
    $owner = User::factory()->create();
    $team = Team::factory()->create();
    $team->members()->attach($owner, ['role' => TeamRole::Owner->value]);
    $organization = app(ProvisionOrganization::class)->handle($team);

    return [$owner, $team, $organization];
}

function connectionFixture(Organization $organization): array
{
    $token = Str::random(64);
    $connection = ExternalConnection::create([
        'organization_id' => $organization->id,
        'name' => 'Sistema ficticio',
        'token_hash' => hash('sha256', $token),
        'enabled' => true,
    ]);

    return [$connection, $token];
}

test('provisioning is repeatable and creates separate physical databases', function () {
    [$owner, $team, $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();
    $again = app(ProvisionOrganization::class)->handle($team);

    expect($again->id)->toBe($alpha->id);
    expect($alpha->status)->toBe('ready');
    expect($alpha->database()->getName())->not->toBe($beta->database()->getName());
    expect($alpha->run(fn () => DB::selectOne('SELECT DATABASE() AS db')->db))->toBe($alpha->database()->getName());
    expect($beta->run(fn () => DB::selectOne('SELECT DATABASE() AS db')->db))->toBe($beta->database()->getName());
    expect(User::find($owner->id)->id)->toBe($owner->id);
    expect(tenant())->toBeNull();
});

test('internal registration writes only to its organization and creates no account or owner team', function () {
    [$owner, $team, $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();
    $users = User::count();
    $teams = Team::count();

    $this->actingAs($owner)->postJson(route('candidates.store', $team), ['name' => 'Persona de prueba', 'email' => 'alpha@example.test'])
        ->assertCreated()->assertJsonPath('data.email', 'alpha@example.test');

    expect($alpha->run(fn () => Candidate::where('email', 'alpha@example.test')->count()))->toBe(1);
    expect($beta->run(fn () => Candidate::count()))->toBe(0);
    expect(User::count())->toBe($users);
    expect(Team::count())->toBe($teams);
    expect(tenant())->toBeNull();
});

test('an operator cannot register in another organization', function () {
    [$owner] = organizationFixture();
    [, $otherTeam, $otherOrganization] = organizationFixture();

    $this->actingAs($owner)->postJson(route('candidates.store', $otherTeam), ['name' => 'Persona de prueba', 'email' => 'blocked@example.test'])->assertForbidden();
    expect($otherOrganization->run(fn () => Candidate::count()))->toBe(0);
});

test('an ordinary member cannot use the administrative intake', function () {
    [, $team, $organization] = organizationFixture();
    $member = User::factory()->create();
    $team->members()->attach($member, ['role' => TeamRole::Member->value]);
    $this->actingAs($member)->postJson(route('candidates.store', $team), ['name' => 'Persona de prueba', 'email' => 'blocked@example.test'])->assertForbidden();
    expect($organization->run(fn () => Candidate::count()))->toBe(0);
});

test('internal intake rejects unauthenticated requests', function () {
    [, $team, $organization] = organizationFixture();
    $this->postJson(route('candidates.store', $team), ['name' => 'Persona de prueba', 'email' => 'blocked@example.test'])->assertUnauthorized();
    expect($organization->run(fn () => Candidate::count()))->toBe(0);
});

test('external intake binds the credential to its organization and handles a replay', function () {
    [, , $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();
    [, $token] = connectionFixture($alpha);
    $payload = ['external_id' => 'source-001', 'name' => 'Persona externa', 'email' => 'external@example.test'];

    $first = $this->withToken($token)->postJson(route('integrations.candidates.store'), $payload)->assertCreated();
    $this->withToken($token)->postJson(route('integrations.candidates.store'), $payload)->assertOk()->assertJsonPath('data.id', $first->json('data.id'));

    expect($alpha->run(fn () => Candidate::count()))->toBe(1);
    expect($alpha->run(fn () => DB::table('candidate_ingestions')->count()))->toBe(1);
    expect($beta->run(fn () => Candidate::count()))->toBe(0);
    expect(tenant())->toBeNull();
});

test('external credentials cannot override their destination in the payload', function () {
    [, , $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();
    [, $token] = connectionFixture($alpha);
    $this->withToken($token)->postJson(route('integrations.candidates.store'), [
        'external_id' => 'source-002', 'name' => 'Persona externa', 'email' => 'blocked@example.test', 'organization_id' => $beta->id,
    ])->assertUnprocessable()->assertJsonValidationErrors('organization_id');
    expect($alpha->run(fn () => Candidate::count()))->toBe(0);
    expect($beta->run(fn () => Candidate::count()))->toBe(0);
});

test('external intake refuses missing invalid and revoked credentials', function () {
    [, , $organization] = organizationFixture();
    [$connection, $token] = connectionFixture($organization);
    $payload = ['external_id' => 'source-003', 'name' => 'Persona externa', 'email' => 'blocked@example.test'];
    $this->postJson(route('integrations.candidates.store'), $payload)->assertUnauthorized();
    $this->withToken(str_repeat('x', 64))->postJson(route('integrations.candidates.store'), $payload)->assertUnauthorized();
    $connection->update(['enabled' => false]);
    $this->withToken($token)->postJson(route('integrations.candidates.store'), $payload)->assertUnauthorized();
    expect($organization->run(fn () => Candidate::count()))->toBe(0);
});

test('external replay with changed data is rejected and releases tenant context after failure', function () {
    [, , $organization] = organizationFixture();
    [, $token] = connectionFixture($organization);
    $payload = ['external_id' => 'source-004', 'name' => 'Persona externa', 'email' => 'external@example.test'];
    $this->withToken($token)->postJson(route('integrations.candidates.store'), $payload)->assertCreated();
    $this->withToken($token)->postJson(route('integrations.candidates.store'), [...$payload, 'name' => 'Cambio no autorizado'])->assertConflict();
    expect(tenant())->toBeNull();
    expect($organization->run(fn () => Candidate::first()->name))->toBe('Persona externa');
});

test('both intakes reuse a basic candidate within one organization without overwriting it', function () {
    [$owner, $team, $organization] = organizationFixture();
    [, $token] = connectionFixture($organization);
    $first = $this->actingAs($owner)->postJson(route('candidates.store', $team), ['name' => 'Nombre confirmado', 'email' => 'same@example.test'])->assertCreated();
    $this->withToken($token)->postJson(route('integrations.candidates.store'), ['external_id' => 'same-001', 'name' => 'Nombre externo', 'email' => 'SAME@example.test'])->assertOk()->assertJsonPath('data.id', $first->json('data.id'));
    expect($organization->run(fn () => Candidate::count()))->toBe(1);
    expect($organization->run(fn () => Candidate::first()->name))->toBe('Nombre confirmado');
});

test('intake validates required data and rejects a malformed email', function () {
    [$owner, $team, $organization] = organizationFixture();
    $this->actingAs($owner)->postJson(route('candidates.store', $team), [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email']);
    $this->actingAs($owner)->postJson(route('candidates.store', $team), ['name' => 'Persona de prueba', 'email' => 'invalid'])->assertUnprocessable()->assertJsonValidationErrors('email');
    expect($organization->run(fn () => Candidate::count()))->toBe(0);
});

test('tenant context is restored after an exception before using a second organization', function () {
    [, , $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();
    expect(fn () => $alpha->run(fn () => throw new RuntimeException('Fallo simulado')))->toThrow(RuntimeException::class);
    expect(tenant())->toBeNull();
    app(RegisterCandidate::class)->handle($beta, 'Segunda persona', 'beta@example.test');
    expect($alpha->run(fn () => Candidate::count()))->toBe(0);
    expect($beta->run(fn () => Candidate::count()))->toBe(1);
    expect(tenant())->toBeNull();
});

test('consecutive jobs keep the authorized organization after a database failure', function () {
    [, , $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();

    expect(fn () => RegisterCandidateJob::dispatchSync($alpha->id, str_repeat('x', 256), 'failed@example.test'))
        ->toThrow(QueryException::class);
    expect(tenant())->toBeNull();

    RegisterCandidateJob::dispatchSync($beta->id, 'Persona en segundo trabajo', 'job-beta@example.test');
    expect($alpha->run(fn () => Candidate::count()))->toBe(0);
    expect($beta->run(fn () => Candidate::first()->email))->toBe('job-beta@example.test');
    expect(tenant())->toBeNull();
});

test('a platform administrator provisions a client and assigns the initial owner once', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_platform_admin' => true])->save();
    $owner = User::factory()->create();
    $payload = ['name' => 'Alerce de prueba', 'owner_name' => $owner->name, 'owner_email' => $owner->email];

    $this->actingAs($owner)->post(route('platform.organizations.store'), $payload)->assertForbidden();
    $this->actingAs($admin)->post(route('platform.organizations.store'), $payload)->assertRedirect(route('platform.organizations.index'));
    $this->post(route('platform.organizations.store'), $payload)->assertRedirect(route('platform.organizations.index'));

    $organization = Organization::query()->where('name', $payload['name'])->sole();
    $team = Team::findOrFail($organization->getAttribute('team_id'));
    expect($organization->status)->toBe('ready');
    expect($owner->teamRole($team))->toBe(TeamRole::Owner);
    expect($organization->run(fn () => Candidate::count()))->toBe(0);
});

test('the signed entry creates a candidate account and saves consent only in the linked organization', function () {
    Notification::fake();
    [, , $alpha] = organizationFixture();
    [, , $beta] = organizationFixture();
    $signed = URL::temporarySignedRoute('candidate.entry', now()->addHour(), ['organization' => $alpha], absolute: false);
    $this->get(str_replace((string) $alpha->getKey(), (string) $beta->getKey(), $signed))->assertForbidden();

    $teamCount = Team::count();
    $email = 'candidate-link@example.test';
    $this->post($signed, [
        'name' => 'Candidata ficticia',
        'email' => $email,
        'password' => 'CandidateDemo456!',
        'password_confirmation' => 'CandidateDemo456!',
        'is_platform_admin' => true,
    ])->assertRedirect($signed);

    $account = User::query()->where('email', $email)->sole();
    expect($account->is_candidate)->toBeTrue();
    expect($account->is_platform_admin)->toBeFalse();
    expect(Team::count())->toBe($teamCount);
    Notification::assertSentTo($account, VerifyEmail::class);
    $this->post($signed, ['consent' => true])->assertForbidden();

    $verify = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), [
        'id' => $account->id,
        'hash' => sha1($account->email),
    ]);
    $this->get($verify)->assertRedirect();
    expect($account->fresh()->hasVerifiedEmail())->toBeTrue();

    $this->from($signed)->post($signed)->assertSessionHasErrors('consent');
    $this->post($signed, ['consent' => true])->assertRedirect($signed);
    $this->post($signed, ['consent' => true])->assertRedirect($signed);
    expect($alpha->run(fn () => Candidate::where('email', $email)->count()))->toBe(1);
    expect($alpha->run(fn () => DB::table('candidate_registrations')->where('user_id', $account->id)->count()))->toBe(1);
    expect($beta->run(fn () => Candidate::count()))->toBe(0);
});
