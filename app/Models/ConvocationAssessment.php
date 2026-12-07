<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

#[Fillable(['convocation_id', 'name', 'form_data', 'source_template_key', 'source_template_id', 'source_template_name', 'position'])]
class ConvocationAssessment extends Model
{
    use TenantConnection;

    protected function casts(): array
    {
        return ['form_data' => 'array'];
    }

    public function convocation(): BelongsTo
    {
        return $this->belongsTo(Convocation::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssessmentAssignment::class);
    }
}
