<?php

namespace App\Actions\Candidates;

use App\Models\Candidate;
use App\Models\ExternalConnection;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RegisterCandidate
{
    public function handle(Organization $organization, string $name, string $email, ?ExternalConnection $connection = null, ?string $externalId = null): Candidate
    {
        if ($organization->status !== 'ready') {
            throw new RuntimeException('La organización no está lista.');
        }

        if ($connection && (string) $connection->organization_id !== (string) $organization->id) {
            throw new RuntimeException('La conexión no corresponde a la organización.');
        }

        $email = mb_strtolower(trim($email));
        $fingerprint = hash('sha256', json_encode([$name, $email], JSON_THROW_ON_ERROR));

        return $organization->run(function () use ($name, $email, $connection, $externalId, $fingerprint): Candidate {
            return DB::connection('tenant')->transaction(function () use ($name, $email, $connection, $externalId, $fingerprint): Candidate {
                if ($connection) {
                    $receipt = DB::connection('tenant')->table('candidate_ingestions')
                        ->where('connection_id', $connection->id)
                        ->where('external_id', $externalId)
                        ->first();

                    if ($receipt) {
                        abort_unless(hash_equals($receipt->fingerprint, $fingerprint), 409, 'El identificador externo ya fue usado con otros datos.');

                        return Candidate::query()->whereKey($receipt->candidate_id)->firstOrFail();
                    }
                }

                $candidate = Candidate::firstOrCreate(['email' => $email], ['name' => $name]);

                if ($connection) {
                    DB::connection('tenant')->table('candidate_ingestions')->insert([
                        'connection_id' => $connection->id,
                        'external_id' => $externalId,
                        'candidate_id' => $candidate->id,
                        'fingerprint' => $fingerprint,
                        'created_at' => now(),
                    ]);
                }

                return $candidate;
            });
        });
    }
}
