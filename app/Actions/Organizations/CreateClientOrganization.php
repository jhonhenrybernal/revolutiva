<?php

namespace App\Actions\Organizations;

use App\Enums\TeamRole;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateClientOrganization
{
    public function __construct(private ProvisionOrganization $provision) {}

    /** @return array{Organization, User} */
    public function handle(string $name, string $ownerName, string $email, ?array $databaseConnection = null): array
    {
        $email = Str::lower($email);
        $existingOwner = User::query()->where('email', $email)->first();

        if ($existingOwner?->is_platform_admin || $existingOwner?->is_candidate) {
            throw ValidationException::withMessages(['owner_email' => 'Usa una cuenta de empresa distinta para el administrador.']);
        }

        $slug = 'client-'.substr(hash('sha256', Str::lower($name).'|'.$email), 0, 24);

        $team = Team::query()->firstOrCreate(['slug' => $slug], ['name' => $name, 'is_personal' => false]);
        $organization = $this->provision->handle($team, $databaseConnection);

        $owner = DB::transaction(function () use ($email, $ownerName, $team): User {
            $owner = User::query()->firstOrCreate(['email' => $email], ['name' => $ownerName, 'password' => Str::random(64)]);

            if ($owner->is_platform_admin || $owner->is_candidate) {
                throw ValidationException::withMessages(['owner_email' => 'Usa una cuenta de empresa distinta para el administrador.']);
            }

            $team->members()->syncWithoutDetaching([$owner->id => ['role' => TeamRole::Owner->value]]);
            if ($owner->current_team_id === null) {
                $owner->switchTeam($team);
            }

            return $owner;
        });

        return [$organization, $owner];
    }
}
