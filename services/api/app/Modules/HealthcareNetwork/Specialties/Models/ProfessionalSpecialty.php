<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * A specialty a professional lists on their profile. Self-declared; only credentials are reviewed.
 *
 * @property string $professional_id
 * @property string $specialty_id
 */
final class ProfessionalSpecialty extends Pivot
{
    protected $table = 'professional_specialties';

    public $timestamps = false;
}
