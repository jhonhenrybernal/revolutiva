<?php

namespace App\Models;

use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Models\Tenant;

/** @property string $status */
class Organization extends Tenant implements TenantWithDatabase
{
    use HasDatabase;

    public function run(callable $callback): mixed
    {
        $originalTenant = tenancy()->tenant;

        try {
            tenancy()->initialize($this);

            return $callback($this);
        } finally {
            if ($originalTenant) {
                tenancy()->initialize($originalTenant);
            } else {
                tenancy()->end();
            }
        }
    }

    /** @return list<string> */
    public static function getCustomColumns(): array
    {
        return ['id', 'team_id', 'name', 'status'];
    }
}
