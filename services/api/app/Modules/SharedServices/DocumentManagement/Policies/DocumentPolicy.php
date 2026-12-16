<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Policies;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;

final class DocumentPolicy
{
    public function access(User $actor, Patient $patient): bool
    {
        return $patient->user_id === $actor->id && $patient->status === 'active';
    }
}
