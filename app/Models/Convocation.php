<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

#[Fillable(['title', 'public_slug', 'description', 'area', 'location', 'work_mode', 'contract_type', 'seniority', 'requirements', 'status', 'opens_at', 'closes_at', 'created_by'])]
class Convocation extends Model
{
    use TenantConnection;

    protected function casts(): array
    {
        return ['opens_at' => 'datetime', 'closes_at' => 'datetime'];
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(ConvocationAssessment::class)->orderBy('position');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
