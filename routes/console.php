<?php

use App\Actions\Organizations\ProvisionOrganization;
use App\Models\Team;
use App\Models\TeamInvitation;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    TeamInvitation::query()
        ->whereNotNull('expires_at')
        ->where('expires_at', '<', now())
        ->delete();
})->daily()->description('Delete expired team invitations');

Artisan::command('organizations:provision {team : ID del equipo}', function (ProvisionOrganization $provision): int {
    if (! config('tenancy.database.auto_create')) {
        $this->error('El modo manual no acepta credenciales por consola. Usa el panel de superadministración para configurar la base existente.');

        return self::FAILURE;
    }

    $team = Team::query()->whereKey($this->argument('team'))->firstOrFail();
    $organization = $provision->handle($team);

    $this->info("Organización {$organization->id} lista.");

    return 0;
})->purpose('Prepara la base MySQL de la organización de un equipo existente');
