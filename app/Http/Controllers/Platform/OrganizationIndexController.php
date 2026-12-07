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
