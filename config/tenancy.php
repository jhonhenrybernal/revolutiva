<?php

use App\Models\Organization;
use Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\TenantDatabaseManagers\MySQLDatabaseManager;
use Stancl\Tenancy\TenantDatabaseManagers\SQLiteDatabaseManager;
use Stancl\Tenancy\UUIDGenerator;

return [
    'tenant_model' => Organization::class,
    'id_generator' => UUIDGenerator::class,
    'domain_model' => Domain::class,
    'central_domains' => ['localhost', '127.0.0.1'],
    'bootstrappers' => [DatabaseTenancyBootstrapper::class],
    'database' => [
        'central_connection' => env('DB_CONNECTION', 'sqlite'),
        'auto_create' => env('TENANCY_DATABASE_AUTO_CREATE', false),
        'manual_connection' => [
            'host' => env('TENANCY_DATABASE_HOST') ?: env('DB_HOST', '127.0.0.1'),
            'port' => (int) (env('TENANCY_DATABASE_PORT') ?: env('DB_PORT', 3306)),
        ],
        'template_tenant_connection' => null,
        'prefix' => env('APP_ENV') === 'testing' ? 'rvt_tenancy_testing_' : 'rvt_tenant_',
        'suffix' => '',
        'managers' => [
            'mysql' => MySQLDatabaseManager::class,
            'sqlite' => SQLiteDatabaseManager::class,
        ],
    ],
    'features' => [],
    'routes' => false,
    'migration_parameters' => [
        '--force' => true,
        '--path' => [database_path('migrations/tenant')],
        '--realpath' => true,
    ],
];
