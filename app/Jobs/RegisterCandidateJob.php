<?php

namespace App\Jobs;

use App\Actions\Candidates\RegisterCandidate;
use App\Models\Organization;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RegisterCandidateJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $organizationId, public string $name, public string $email) {}

    public function handle(RegisterCandidate $register): void
    {
        $organization = Organization::findOrFail($this->organizationId);
        $register->handle($organization, $this->name, $this->email);
    }
}
