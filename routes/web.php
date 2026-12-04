<?php

use App\Http\Controllers\ContactLeadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaunchSubscriberController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

// Formulario "Hablemos" de la landing (máximo 5 envíos por minuto por visitante).
Route::post('contacto', [ContactLeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact-leads.store');

// Lista "Avísame del lanzamiento" de THiNK OS (máximo 5 envíos por minuto por visitante).
Route::post('lanzamiento-think-os', [LaunchSubscriberController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('launch-subscribers.store');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';
