<?php

namespace App\Http\Controllers\Platform;

use App\Models\Organization;
use Inertia\Inertia;
use Inertia\Response;

class OrganizationIndexController
{
    public function __invoke(): Response
    {
        return Inertia::render('platform/Organizations', [
            'automaticDatabaseCreation' => (bool) config('tenancy.database.auto_create'),
            'databaseDefaults' => [
                'host' => config('database.connections.mysql.host', '127.0.0.1'),
                'port' => config('database.connections.mysql.port', 3306),
                'hostPortEditable' => (bool) config('tenancy.database.manual_connection.host_port_editable'),
            ],
            'organizations' => Organization::query()
                ->select(['id', 'name', 'status'])
                ->orderBy('name')
                ->toBase()
                ->get()
                ->map(fn (object $organization): array => [
                    'id' => $organization->id,
                    'name' => $organization->name,
                    'status' => $organization->status,
                ]),
        ]);
    }
}
