<?php

namespace App\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrganizationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (config('tenancy.database.auto_create') || config('tenancy.database.manual_connection.host_port_editable')) {
            return;
        }

        $this->merge([
            'database_host' => config('database.connections.mysql.host', '127.0.0.1'),
            'database_port' => config('database.connections.mysql.port', 3306),
        ]);
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $databaseRules = config('tenancy.database.auto_create')
            ? ['prohibited']
            : ['required'];

        return [
            'name' => ['required', 'string', 'max:160'],
            'owner_name' => ['required', 'string', 'max:160'],
            'owner_email' => ['required', 'email', 'max:255'],
            'database_host' => [...$databaseRules, 'string', 'max:255', 'regex:/^[a-zA-Z0-9.:-]+$/'],
            'database_port' => [...$databaseRules, 'integer', 'between:1,65535'],
            'database_name' => [...$databaseRules, 'string', 'max:64', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'database_username' => [...$databaseRules, 'string', 'max:128'],
            'database_password' => [...$databaseRules, 'string', 'max:255'],
        ];
    }
}
