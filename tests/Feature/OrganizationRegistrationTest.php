<?php

use App\Models\OrganizationRegistrationRequest as Registration;
use App\Models\Team;
use App\Models\User;
use App\Notifications\OrganizationRegistrationLink;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

test('a company can request registration without creating a tenant or user before email confirmation', function () {
    Notification::fake();

    $this->post(route('organizations.register.store'), [
        'organization_name' => 'Empresa Demostración S.A.S.',
        'owner_name' => 'Ana Pérez',
        'email' => 'Ana@Empresa.com',
    ])->assertRedirect(route('organizations.register.sent'));

    $registration = Registration::sole();
    expect($registration->email)->toBe('ana@empresa.com')
        ->and($registration->status)->toBe('pending_email_verification')
        ->and(User::count())->toBe(0)
        ->and(Team::count())->toBe(0);

    Notification::assertSentOnDemand(OrganizationRegistrationLink::class, fn (OrganizationRegistrationLink $notification, array $channels, AnonymousNotifiable $notifiable): bool => $notifiable->routes['mail'] === 'ana@empresa.com'
        && str_contains($notification->url, '/registro/empresa/completar/'));
});

test('a confirmed company request creates a verified owner account and waits for platform review', function () {
    $this->withoutVite();
    Notification::fake();
    $completionUrl = null;

    $this->post(route('organizations.register.store'), [
        'organization_name' => 'Nimbora Logística',
        'owner_name' => 'Ana Pérez',
        'email' => 'ana@nimbora.test',
    ])->assertRedirect(route('organizations.register.sent'));

    Notification::assertSentOnDemand(OrganizationRegistrationLink::class, function (OrganizationRegistrationLink $notification) use (&$completionUrl): bool {
        $completionUrl = $notification->url;

        return true;
    });

    $this->get($completionUrl)->assertOk();
    $registration = Registration::sole();

    $this->post($completionUrl, [
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertRedirect(route('organizations.register.pending'));

    $owner = User::sole();
    expect($owner->hasVerifiedEmail())->toBeTrue()
        ->and($owner->current_team_id)->toBeNull()
        ->and(Team::count())->toBe(0)
        ->and($registration->fresh()->status)->toBe('pending_review')
        ->and($registration->fresh()->user_id)->toBe($owner->id);

    $this->post(route('login.store'), ['email' => $owner->email, 'password' => 'StrongPassword123!'])
        ->assertRedirect(route('organizations.register.pending'));
});

test('think os entry sends a company owner pending review to the existing notice', function () {
    $owner = User::factory()->create();

    Registration::query()->create([
        'organization_name' => 'Nimbora Logística',
        'owner_name' => $owner->name,
        'email' => $owner->email,
        'status' => 'pending_review',
        'email_verified_at' => now(),
        'user_id' => $owner->id,
    ]);

    $this->actingAs($owner)
        ->get(route('think-os.entry'))
        ->assertRedirect(route('organizations.register.pending'));
});

test('only a platform administrator can read the registration review queue', function () {
    $this->get(route('platform.organization-registrations.index'))->assertRedirect(route('login'));

    $owner = User::factory()->create();
    $this->actingAs($owner)->get(route('platform.organization-registrations.index'))->assertForbidden();

    $admin = User::factory()->create();
    $admin->forceFill(['is_platform_admin' => true])->save();
    Registration::query()->create([
        'organization_name' => 'Nimbora Logística',
        'owner_name' => 'Ana Pérez',
        'email' => 'ana@nimbora.test',
        'status' => 'pending_review',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($admin)->withoutVite()->get(route('platform.organization-registrations.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('platform/OrganizationRegistrations')
            ->has('requests', 1)
            ->where('requests.0.status', 'pending_review'));
});
