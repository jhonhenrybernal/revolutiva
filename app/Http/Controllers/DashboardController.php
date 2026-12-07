<?php

namespace App\Http\Controllers;

use App\Enums\TeamRole;
use App\Models\Organization;
use App\Models\TeamInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $email = strtolower($request->user()->email);

        $pendingInvitations = TeamInvitation::query()
            ->with(['inviter', 'team'])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('accepted_at')
            ->where(fn ($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->latest()
            ->get()
            ->map(fn (TeamInvitation $invitation) => [
                'code' => $invitation->code,
                'inviterName' => $invitation->inviter->name,
                'team' => [
                    'name' => $invitation->team->name,
                    'slug' => $invitation->team->slug,
                ],
            ]);

        $team = $request->user()->currentTeam;
        $organization = $team && $request->user()->teamRole($team)?->isAtLeast(TeamRole::Admin)
            ? Organization::query()->where('team_id', $team->id)->where('status', 'ready')->first()
            : null;

        return Inertia::render('Dashboard', [
            'pendingInvitations' => $pendingInvitations,
            'candidateEntryUrl' => $organization
                ? url(URL::temporarySignedRoute('candidate.entry', now()->addWeek(), ['organization' => $organization], absolute: false))
                : null,
        ]);
    }
}
