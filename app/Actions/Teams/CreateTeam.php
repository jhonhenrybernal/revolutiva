<?php

namespace App\Actions\Teams;

use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateTeam
{
    /**
     * Create a new team and add the user as owner.
     */
    public function handle(
        User $user,
        string $name,
        bool $isPersonal = false,
        bool $switchToNewTeam = true,
    ): Team {
        return DB::transaction(function () use ($user, $name, $isPersonal, $switchToNewTeam) {
            $team = Team::create([
                'name' => $name,
                'is_personal' => $isPersonal,
            ]);

            $membership = $team->memberships()->create([
                'user_id' => $user->id,
                'role' => TeamRole::Owner,
            ]);

            if ($switchToNewTeam) {
                $user->switchTeam($team);
            }

            return $team;
        });
    }
}
