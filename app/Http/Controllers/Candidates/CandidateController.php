<?php

namespace App\Http\Controllers\Candidates;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Organization;
use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CandidateController extends Controller
{
    public function index(Request $request, Team $current_team): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'registration' => ['nullable', Rule::in(['all', 'complete', 'pending'])],
        ]);

        $search = trim($filters['search'] ?? '');
        $registration = $filters['registration'] ?? 'all';
        $organization = $this->organizationFor($current_team);

        $result = $organization->run(function () use ($search, $registration): array {
            $query = Candidate::query()
                ->leftJoin('candidate_registrations', 'candidate_registrations.candidate_id', '=', 'candidates.id')
                ->select([
                    'candidates.id',
                    'candidates.name',
                    'candidates.email',
                    'candidates.created_at',
                    'candidate_registrations.consented_at',
                    'candidate_registrations.user_id',
                ]);

            if ($search !== '') {
                $query->where(fn (Builder $query) => $query
                    ->where('candidates.name', 'like', '%'.$search.'%')
                    ->orWhere('candidates.email', 'like', '%'.$search.'%'));
            }

            if ($registration === 'complete') {
                $query->whereNotNull('candidate_registrations.user_id');
            } elseif ($registration === 'pending') {
                $query->whereNull('candidate_registrations.user_id');
            }

            $total = Candidate::query()->count();
            $completed = DB::connection('tenant')->table('candidate_registrations')->count();
            $candidates = $query
                ->orderByDesc('candidates.created_at')
                ->orderByDesc('candidates.id')
                ->paginate(15)
                ->withQueryString()
                ->through(fn (Candidate $candidate): array => [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'email' => $candidate->email,
                    'createdAt' => $candidate->created_at?->toIso8601String(),
                    'registrationComplete' => $candidate->user_id !== null,
                ]);

            return [
                'candidates' => $candidates,
                'stats' => [
                    'total' => $total,
                    'complete' => $completed,
                    'pending' => max(0, $total - $completed),
                ],
            ];
        });

        return Inertia::render('candidates/Index', [
            ...$result,
            'filters' => [
                'search' => $search,
                'registration' => $registration,
            ],
        ]);
    }

    public function show(Team $current_team, int $candidate): Response
    {
        $organization = $this->organizationFor($current_team);

        $candidateData = $organization->run(function () use ($candidate): array {
            $record = Candidate::query()
                ->leftJoin('candidate_registrations', 'candidate_registrations.candidate_id', '=', 'candidates.id')
                ->select([
                    'candidates.id',
                    'candidates.name',
                    'candidates.email',
                    'candidates.created_at',
                    'candidate_registrations.consented_at',
                    'candidate_registrations.user_id',
                ])
                ->where('candidates.id', $candidate)
                ->firstOrFail();

            return [
                'id' => $record->id,
                'name' => $record->name,
                'email' => $record->email,
                'createdAt' => $record->created_at?->toIso8601String(),
                'registrationComplete' => $record->user_id !== null,
                'consentedAt' => $record->consented_at,
            ];
        });

        return Inertia::render('candidates/Show', [
            'candidate' => $candidateData,
        ]);
    }

    private function organizationFor(Team $team): Organization
    {
        return Organization::query()
            ->where('team_id', $team->id)
            ->where('status', 'ready')
            ->firstOrFail();
    }
}
