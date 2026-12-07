<?php

namespace App\Http\Controllers\Candidates;

use App\Actions\Candidates\RegisterCandidate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Candidates\RegisterCandidateRequest;
use App\Models\Organization;
use App\Models\Team;
use Illuminate\Http\JsonResponse;

class InternalCandidateController extends Controller
{
    public function __invoke(RegisterCandidateRequest $request, Team $current_team, RegisterCandidate $register): JsonResponse
    {
        $organization = Organization::where('team_id', $current_team->id)->where('status', 'ready')->firstOrFail();
        $candidate = $register->handle($organization, $request->validated('name'), $request->validated('email'));

        return response()->json(['data' => $candidate->only(['id', 'name', 'email'])], $candidate->wasRecentlyCreated ? 201 : 200);
    }
}
