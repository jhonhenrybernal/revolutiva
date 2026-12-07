<?php

namespace App\Actions\Organizations;

use App\Models\Organization;
use App\Models\Team;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class ProvisionOrganization
{
    public function handle(Team $team): Organization
    {
        $central = DB::connection(config('tenancy.database.central_connection'));

        if ($central->getDriverName() !== 'mysql') {
            throw new RuntimeException('El aprovisionamiento de organizaciones requiere MySQL.');
        }

        $lock = 'rvt_provision_'.hash('sha1', $central->getDatabaseName().':'.$team->id);

        if ((int) $central->selectOne('SELECT GET_LOCK(?, 10) AS acquired', [$lock], false)->acquired !== 1) {
            throw new RuntimeException('Hay otro aprovisionamiento en curso para este equipo.');
        }

        try {
            $organization = Organization::firstOrCreate(
                ['team_id' => $team->id],
                ['name' => $team->name, 'status' => 'provisioning'],
            );

            if ($organization->status === 'ready') {
                return $organization;
            }

            try {
                $organization->update(['status' => 'provisioning']);
                $database = $organization->database();
                $manager = $database->manager();

                if (! $manager->databaseExists($database->getName()) && ! $manager->createDatabase($organization)) {
                    throw new RuntimeException('No se pudo crear la base de la organización.');
                }

                $status = $organization->run(fn () => Artisan::call('migrate', [
                    '--database' => 'tenant',
                    ...config('tenancy.migration_parameters'),
                ]));

                if ($status !== 0) {
                    throw new RuntimeException('No se completaron las migraciones de la organización.');
                }

                $organization->update(['status' => 'ready']);
            } catch (Throwable $exception) {
                $organization->update(['status' => 'failed']);
                throw $exception;
            }

            return $organization;
        } finally {
            $central->selectOne('SELECT RELEASE_LOCK(?)', [$lock], false);
        }
    }
}
