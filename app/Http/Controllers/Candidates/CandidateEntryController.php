<?php

namespace App\Http\Controllers\Candidates;

use App\Actions\Candidates\CompleteCandidateRegistration;
use App\Http\Requests\Candidates\SubmitCandidateEntryRequest;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class CandidateEntryController
{
    public function show(Request $request, Organization $organization): Response
    {
        abort_unless($organization->status === 'ready', 404);
        $continueUrl = null;
        if ($request->filled('continue_team') && $request->filled('continue_convocation')) {
            $team = Team::query()->where('slug', $request->string('continue_team')->toString())->firstOrFail();
            $continueUrl = route('convocations.apply.show', [$team->slug, $request->string('continue_convocation')->toString()]);
        }
        $user = $request->user();

        if (! $user || ! $user->hasVerifiedEmail()) {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        return Inertia::render('auth/CandidateEntry', [
            'organization' => $organization->getAttribute('name'),
            'submitUrl' => $request->getRequestUri(),
            'signedIn' => $user !== null,
            'verified' => $user?->hasVerifiedEmail() ?? false,
            'registered' => $user?->hasVerifiedEmail() && $organization->run(fn () => DB::connection('tenant')
                ->table('candidate_registrations')->where('user_id', $user->id)->exists()),
            'continueUrl' => $continueUrl,
        ]);
    }

    public function store(SubmitCandidateEntryRequest $request, Organization $organization, CompleteCandidateRegistration $complete): RedirectResponse
    {
        abort_unless($organization->status === 'ready', 404);

        if ($user = $request->user()) {
            abort_unless($user->hasVerifiedEmail(), 403);
            $complete->handle($organization, $user);

            return redirect()->to($request->getRequestUri());
        }

        try {
            $user = new User($request->safe()->only(['name', 'email', 'password']));
            $user->forceFill(['is_candidate' => true])->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Ese correo ya tiene una cuenta. Inicia sesión para continuar.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('url.intended', $request->fullUrl());

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()->to($request->getRequestUri());
    }
}
