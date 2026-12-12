<?php

namespace App\Http\Controllers\Platform;

use App\Models\Organization;
use App\Models\OrganizationRegistrationRequest;
use Inertia\Inertia;
use Inertia\Response;

class OrganizationRegistrationIndexController
{
    public function __invoke(): Response
    {
        return Inertia::render('platform/OrganizationRegistrations', [
            'requests' => OrganizationRegistrationRequest::query()
                ->whereIn('status', ['pending_email_verification', 'pending_review'])
                ->orderBy('email_verified_at')
                ->get(['id', 'organization_name', 'owner_name', 'email', 'status', 'email_verified_at']),
            'organizations' => Organization::query()
                ->select(['id', 'name', 'status'])
                ->orderBy('name')
                ->toBase()
                ->get()
                ->map(fn (object $organization): array => ['id' => $organization->id, 'name' => $organization->name, 'status' => $organization->status]),
            'automaticDatabaseCreation' => (bool) config('tenancy.database.auto_create'),
            'databaseDefaults' => [
                'host' => config('database.connections.mysql.host', '127.0.0.1'),
                'port' => config('database.connections.mysql.port', 3306),
                'hostPortEditable' => (bool) config('tenancy.database.manual_connection.host_port_editable'),
            ],
        ]);
    }
}
