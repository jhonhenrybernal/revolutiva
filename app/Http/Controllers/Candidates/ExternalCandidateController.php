<?php

namespace App\Http\Controllers\Candidates;

use App\Actions\Candidates\RegisterCandidate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Candidates\RegisterCandidateRequest;
use App\Models\ExternalConnection;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;

class ExternalCandidateController extends Controller
{
    public function __invoke(RegisterCandidateRequest $request, RegisterCandidate $register): JsonResponse
    {
        /** @var ExternalConnection $connection */
        $connection = $request->attributes->get('external_connection');
        $organization = $connection->organization;
        abort_unless($organization instanceof Organization, 401);
        $candidate = $register->handle($organization, $request->validated('name'), $request->validated('email'), $connection, $request->validated('external_id'));

        return response()->json(['data' => $candidate->only(['id', 'name', 'email'])], $candidate->wasRecentlyCreated ? 201 : 200);
    }
}
