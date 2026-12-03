<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Persona que dejó sus datos en el formulario "Hablemos" de la landing.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property Carbon $data_consent_at
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'phone', 'data_consent_at', 'ip_address'])]
class ContactLead extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_consent_at' => 'datetime',
        ];
    }
}
