<?php

namespace App\Http\Responses\Concerns;

use App\Models\OrganizationRegistrationRequest;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

trait RedirectsToCurrentTeam
{
    protected function redirectPathForCurrentTeam(Request $request, string $redirect): string
    {
        $user = $request->user();

        if ($user?->can('manage-platform')) {
            return route('platform.organizations.index');
        }

        if ($user && $user->is_candidate && ! $user->currentTeam) {
            return route('candidate.home');
        }

        if ($user && ! $user->currentTeam && OrganizationRegistrationRequest::query()
            ->where('user_id', $user->id)
            ->where('status', 'pending_review')
            ->exists()) {
            return route('organizations.register.pending');
        }

        $team = $this->currentTeam($request);

        URL::defaults(['current_team' => $team->slug]);

        return "/{$team->slug}{$redirect}";
    }

    protected function currentTeam(Request $request): Team
    {
        $user = $request->user();

        abort_if(! $user, 403);

        $team = $user->currentTeam ?? $user->personalTeam();

        abort_if(! $team, 403);

        return $team;
    }
}
