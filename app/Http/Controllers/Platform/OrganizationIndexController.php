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
                'host' => config('tenancy.database.manual_connection.host'),
                'port' => config('tenancy.database.manual_connection.port'),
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
