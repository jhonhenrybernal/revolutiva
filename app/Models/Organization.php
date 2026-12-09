<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Models\Tenant;

/** @property string $status */
#[Hidden([
    'data',
    'tenancy_db_connection',
    'tenancy_db_host',
    'tenancy_db_port',
    'tenancy_db_name',
    'tenancy_db_username',
    'tenancy_db_password',
])]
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

    protected function casts(): array
    {
        return [
            'tenancy_db_password' => 'encrypted',
        ];
    }

    /** @return list<string> */
    public static function getCustomColumns(): array
    {
        return ['id', 'team_id', 'name', 'status'];
    }
}
