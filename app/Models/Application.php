<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\TenantConnection;

#[Fillable(['candidate_id', 'convocation_id', 'status', 'source', 'applied_at', 'consented_at'])]
class Application extends Model
{
    use TenantConnection;

    protected function casts(): array
    {
        return ['applied_at' => 'datetime', 'consented_at' => 'datetime'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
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
