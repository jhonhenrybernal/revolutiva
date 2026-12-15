<?php

namespace App\Http\Controllers;

use App\Models\OrganizationRegistrationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ThinkOsEntryController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->can('manage-platform')) {
            return to_route('platform.organizations.index');
        }

        if ($user->is_candidate && ! $user->currentTeam) {
            return to_route('candidate.home');
        }

        if (! $user->currentTeam && OrganizationRegistrationRequest::query()
            ->where('user_id', $user->id)
            ->where('status', 'pending_review')
            ->exists()) {
            return to_route('organizations.register.pending');
        }

        $team = $user->currentTeam ?? $user->personalTeam();

        abort_if(! $team, 403);

        return to_route('dashboard', ['current_team' => $team->slug]);
    }
}
