<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

#[Fillable(['assessment_attempt_id', 'field_name', 'response'])]
class AssessmentResponse extends Model
{
    use TenantConnection;

    protected function casts(): array
    {
        return ['response' => 'array'];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssessmentAttempt::class, 'assessment_attempt_id');
    }
}
