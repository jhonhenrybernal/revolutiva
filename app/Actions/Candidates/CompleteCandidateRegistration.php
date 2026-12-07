<?php

namespace App\Actions\Candidates;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CompleteCandidateRegistration
{
    public function __construct(private RegisterCandidate $register) {}

    public function handle(Organization $organization, User $user): void
    {
        $organization->run(function () use ($organization, $user): void {
            $connection = DB::connection('tenant');

            $connection->transaction(function () use ($connection, $organization, $user): void {
                $registrations = $connection->table('candidate_registrations');

                if ($registrations->where('user_id', $user->id)->exists()) {
                    return;
                }

                $candidate = $this->register->handle($organization, $user->name, $user->email);
                $connection->table('candidate_registrations')->insertOrIgnore(['candidate_id' => $candidate->getKey(), 'user_id' => $user->id, 'consented_at' => now()]);

                abort_unless($connection->table('candidate_registrations')->where('user_id', $user->id)->exists(), 409);
            }, 3);
        });
    }
}
