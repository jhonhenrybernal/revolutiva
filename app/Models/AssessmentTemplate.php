<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

#[Fillable(['name', 'form_data', 'source_template_key', 'source_template_id', 'source_template_name', 'created_by', 'status'])]
class AssessmentTemplate extends Model
{
    use TenantConnection;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'form_data' => 'array',
        ];
    }
}
