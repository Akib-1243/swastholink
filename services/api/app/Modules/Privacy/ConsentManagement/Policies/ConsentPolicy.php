<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Policies;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;

/** Only the patient gives, denies or takes back consent. Nobody can do it for them. */
final class ConsentPolicy
{
    public function decide(User $actor, ?Patient $patient): bool
    {
        return $patient !== null && $patient->user_id === $actor->id;
    }
}
