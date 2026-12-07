<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;

abstract class TenancyTestCase extends TestCase
{
    use RefreshDatabase {
        refreshDatabase as private refreshDisposableDatabase;
    }

    public function refreshDatabase(): void
    {
        if (! app()->environment('testing')
            || config('database.default') !== 'mysql'
            || config('database.connections.mysql.database') !== 'rvt_tenancy_testing'
            || config('tenancy.database.prefix') !== 'rvt_tenancy_testing_'
            || filled(config('database.connections.mysql.url'))) {
            throw new RuntimeException('La suite requiere la base MySQL descartable rvt_tenancy_testing.');
        }

        $this->refreshDisposableDatabase();
    }
}
