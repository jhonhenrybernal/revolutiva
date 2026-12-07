<?php

use App\Http\Controllers\Candidates\ExternalCandidateController;
use App\Http\Middleware\ResolveExternalOrganization;
use Illuminate\Support\Facades\Route;

Route::post('integrations/candidates', ExternalCandidateController::class)
    ->middleware([ResolveExternalOrganization::class, 'throttle:60,1'])
    ->name('integrations.candidates.store');
