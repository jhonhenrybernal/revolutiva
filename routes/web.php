<?php

use App\Http\Controllers\AssessmentTemplates\AssessmentTemplateController;
use App\Http\Controllers\Candidates\CandidateController;
use App\Http\Controllers\Candidates\CandidateEntryController;
use App\Http\Controllers\Candidates\InternalCandidateController;
use App\Http\Controllers\ContactLeadController;
use App\Http\Controllers\Convocations\ConvocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaunchSubscriberController;
use App\Http\Controllers\OrganizationRegistrationController;
use App\Http\Controllers\Platform\OrganizationIndexController;
use App\Http\Controllers\Platform\OrganizationRegistrationIndexController;
use App\Http\Controllers\Platform\OrganizationRegistrationProvisionController;
use App\Http\Controllers\Platform\OrganizationStoreController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Controllers\ThinkOsEntryController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::get('think-os', ThinkOsEntryController::class)->middleware('auth')->name('think-os.entry');

Route::post('contacto', [ContactLeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact-leads.store');

Route::post('lanzamiento-think-os', [LaunchSubscriberController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('launch-subscribers.store');

Route::prefix('registro/empresa')->name('organizations.register.')->controller(OrganizationRegistrationController::class)->group(function (): void {
    Route::get('/', 'create')->name('create');
    Route::post('/', 'store')->middleware('throttle:5,1')->name('store');
    Route::post('/reenviar', 'resend')->middleware('throttle:3,1')->name('resend');
    Route::get('/enviado', 'sent')->name('sent');
    Route::get('/completar/{organizationRegistration}', 'complete')->middleware('signed:relative')->name('complete.show');
    Route::post('/completar/{organizationRegistration}', 'storeCompletion')->middleware(['signed:relative', 'throttle:5,1'])->name('complete.store');
    Route::get('/pendiente', 'pending')->name('pending');
});

Route::get('platform/organizations', OrganizationIndexController::class)
    ->middleware(['auth', 'verified', 'can:manage-platform'])
    ->name('platform.organizations.index');

Route::post('platform/organizations', OrganizationStoreController::class)
    ->middleware(['auth', 'verified', 'can:manage-platform', 'throttle:10,1'])
    ->name('platform.organizations.store');

Route::get('platform/organization-registrations', OrganizationRegistrationIndexController::class)
    ->middleware(['auth', 'verified', 'can:manage-platform'])
    ->name('platform.organization-registrations.index');

Route::post('platform/organization-registrations/{organizationRegistration}/provision', OrganizationRegistrationProvisionController::class)
    ->middleware(['auth', 'verified', 'can:manage-platform', 'throttle:10,1'])
    ->name('platform.organization-registrations.provision');

Route::inertia('candidate/account', 'auth/CandidateHome')->middleware('auth')->name('candidate.home');
Route::get('candidate/register/{organization}', [CandidateEntryController::class, 'show'])
    ->middleware('signed:relative')->name('candidate.entry');
Route::post('candidate/register/{organization}', [CandidateEntryController::class, 'store'])
    ->middleware(['signed:relative', 'throttle:10,1']);

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::prefix('{current_team}/formularios/plantillas')
    ->name('assessment-templates.')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class.':admin'])
    ->controller(AssessmentTemplateController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/nueva', 'create')->name('create');
        Route::post('/', 'store')->middleware('throttle:30,1')->name('store');
        Route::get('/{template}/editar', 'edit')->whereNumber('template')->name('edit');
        Route::put('/{template}', 'update')->whereNumber('template')->middleware('throttle:30,1')->name('update');
        Route::post('/{template}/publicar', 'publish')->whereNumber('template')->middleware('throttle:20,1')->name('publish');
        Route::delete('/{template}', 'destroy')->whereNumber('template')->name('destroy');
    });

Route::prefix('{current_team}/candidates')
    ->name('candidates.')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class.':admin'])
    ->controller(CandidateController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{candidate}', 'show')->whereNumber('candidate')->name('show');
    });

Route::prefix('{current_team}/convocatorias')
    ->name('convocations.')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class.':admin'])
    ->controller(ConvocationController::class)
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/nueva', 'create')->name('create');
        Route::post('/', 'store')->middleware('throttle:20,1')->name('store');
        Route::post('/{convocation}/publicar', 'publish')->whereNumber('convocation')->middleware('throttle:20,1')->name('publish');
        Route::get('/{convocation}/detalle', 'show')->whereNumber('convocation')->name('show');
    });

Route::get('{team}/convocatorias/{slug}', [ConvocationController::class, 'public'])
    ->name('convocations.public');

Route::prefix('{team}/convocatorias/{slug}')
    ->name('convocations.apply.')
    ->middleware(['auth', 'verified'])
    ->controller(ConvocationController::class)
    ->group(function (): void {
        Route::get('/postular', 'applyShow')->name('show');
        Route::post('/postular', 'apply')->middleware('throttle:10,1')->name('start');
    });

Route::prefix('{team}/postulaciones/{application}/evaluaciones/{assignment}')
    ->name('convocations.assessment.')
    ->whereNumber(['application', 'assignment'])
    ->middleware(['auth', 'verified'])
    ->controller(ConvocationController::class)
    ->group(function (): void {
        Route::get('/', 'assessmentShow')->name('show');
        Route::put('/', 'saveAssessment')->middleware('throttle:30,1')->name('save');
        Route::post('/enviar', 'finishAssessment')->middleware('throttle:10,1')->name('finish');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';

Route::post('{current_team}/candidates', InternalCandidateController::class)
    ->middleware(['auth', EnsureTeamMembership::class])
    ->name('candidates.store');
