<?php

namespace App\Actions\Organizations;

use App\Models\Organization;
use App\Models\Team;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ProvisionOrganization
{
    public function handle(Team $team, ?array $databaseConnection = null): Organization
    {
        $central = DB::connection(config('tenancy.database.central_connection'));

        if ($central->getDriverName() !== 'mysql') {
            throw new TenantProvisioningException('El aprovisionamiento de organizaciones requiere MySQL.');
        }

        $lock = 'rvt_provision_'.hash('sha1', $central->getDatabaseName().':'.$team->id);

        if ((int) $central->selectOne('SELECT GET_LOCK(?, 10) AS acquired', [$lock], false)->acquired !== 1) {
            throw new TenantProvisioningException('Hay otro aprovisionamiento en curso para esta organización. Intenta de nuevo en unos minutos.');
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
                $automaticCreation = (bool) config('tenancy.database.auto_create');

                if (! $automaticCreation) {
                    if ($databaseConnection === null) {
                        throw new TenantProvisioningException('Configura la conexión MySQL de la base creada manualmente.');
                    }

                    $this->assertManualDatabaseIsIsolated($organization, $databaseConnection);
                    $this->setManualDatabaseConnection($organization, $databaseConnection);
                    $organization->save();
                }

                $organization->update(['status' => 'provisioning']);
                $database = $organization->database();

                if ($automaticCreation) {
                    $manager = $database->manager();

                    if (! $manager->databaseExists($database->getName()) && ! $manager->createDatabase($organization)) {
                        throw new TenantProvisioningException('No se pudo crear la base de la organización.');
                    }
                }

                $organization->run(function (): void {
                    DB::connection('tenant')->select('SELECT 1');

                    $status = Artisan::call('migrate', [
                        '--database' => 'tenant',
                        ...config('tenancy.migration_parameters'),
                    ]);

                    if ($status !== 0) {
                        throw new TenantProvisioningException('No se completaron las migraciones de la organización.');
                    }
                });

                $organization->update(['status' => 'ready']);
            } catch (Throwable $exception) {
                $organization->update(['status' => 'failed']);

                if (! $exception instanceof TenantProvisioningException) {
                    Log::error('Falló el aprovisionamiento de la base de una organización.', [
                        'organization_id' => $organization->id,
                        'exception_type' => $exception::class,
                    ]);

                    throw new TenantProvisioningException('No fue posible conectar o preparar la base de la organización. Revisa los datos y vuelve a intentar.', previous: $exception);
                }

                throw $exception;
            }

            return $organization;
        } finally {
            $central->selectOne('SELECT RELEASE_LOCK(?)', [$lock], false);
        }
    }

    /** @param array{host: string, port: int, database: string, username: string, password: string} $databaseConnection */
    private function setManualDatabaseConnection(Organization $organization, array $databaseConnection): void
    {
        $organization->setInternal('db_connection', 'mysql');
        $organization->setInternal('db_host', $databaseConnection['host']);
        $organization->setInternal('db_port', $databaseConnection['port']);
        $organization->setInternal('db_name', $databaseConnection['database']);
        $organization->setInternal('db_username', $databaseConnection['username']);
        $organization->setInternal('db_password', $databaseConnection['password']);
    }

    private function assertManualDatabaseIsIsolated(Organization $organization, array $databaseConnection): void
    {
        $central = DB::connection(config('tenancy.database.central_connection'));
        $databaseName = Str::lower($databaseConnection['database']);
        $centralDatabase = Str::lower((string) $central->getDatabaseName());
        $databaseHost = Str::lower($databaseConnection['host']);
        $databasePort = $databaseConnection['port'];

        if (! config('tenancy.database.manual_connection.host_port_editable')) {
            $manualHost = Str::lower((string) $central->getConfig('host'));
            $manualPort = (int) $central->getConfig('port');

            if ($databaseHost !== $manualHost || $databasePort !== $manualPort) {
                throw new TenantProvisioningException('El servidor y puerto deben coincidir con los configurados para las bases tenant manuales.');
            }
        }

        if ($databaseName === $centralDatabase || in_array($databaseName, ['mysql', 'information_schema', 'performance_schema', 'sys'], true)) {
            throw new TenantProvisioningException('Selecciona una base exclusiva para esta organización, distinta de la base central.');
        }

        $databaseAlreadyAssigned = Organization::query()
            ->where('id', '!=', $organization->getKey())
            ->get(['id', 'data'])
            ->contains(function (Organization $otherOrganization) use ($databaseName, $databaseHost, $databasePort): bool {
                $otherConnection = $otherOrganization->database()->connection();

                return Str::lower((string) $otherOrganization->database()->getName()) === $databaseName
                    && Str::lower((string) ($otherConnection['host'] ?? '')) === $databaseHost
                    && (int) ($otherConnection['port'] ?? 3306) === $databasePort;
            });

        if ($databaseAlreadyAssigned) {
            throw new TenantProvisioningException('Esa base ya está asociada a otra organización. Selecciona una base exclusiva.');
        }
    }
}
