<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Policies;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;

/** Patients describe themselves. Providers never edit this profile. */
final class PatientPolicy
{
    public function update(User $actor, Patient $patient): bool
    {
        return $patient->user_id === $actor->id;
    }
}
