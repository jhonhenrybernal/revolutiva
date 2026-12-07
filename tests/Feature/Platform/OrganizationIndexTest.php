<?php

use App\Enums\TeamRole;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the central organization catalog requires a platform administrator', function () {
    $team = Team::factory()->create();
    $owner = User::factory()->create(['current_team_id' => $team->id]);
    $team->members()->attach($owner, ['role' => TeamRole::Owner->value]);

    $this->get(route('platform.organizations.index'))->assertRedirect(route('login'));
    $this->actingAs($owner)->get(route('platform.organizations.index'))->assertForbidden();
});

test('a platform administrator without a team logs in to the central organization catalog', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_platform_admin' => true])->save();
    $team = Team::factory()->create();
    $organization = Organization::create(['team_id' => $team->id, 'name' => 'Nimbora Logística', 'status' => 'ready']);

    $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('platform.organizations.index'));

    $this->withoutVite();
    $this->get(route('platform.organizations.index'))->assertInertia(fn (Assert $page) => $page
        ->component('platform/Organizations')
        ->has('organizations', 1)
        ->where('organizations.0.id', $organization->id)
        ->where('organizations.0.name', 'Nimbora Logística')
        ->where('organizations.0.status', 'ready')
        ->missing('organizations.0.data'));
});
