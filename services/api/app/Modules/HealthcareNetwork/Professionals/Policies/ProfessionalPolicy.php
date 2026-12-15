<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Policies;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Identity\Models\User;

/** A professional profile belongs to one person, who alone may change it. */
final class ProfessionalPolicy
{
    public function create(User $actor): bool
    {
        return $actor->hasVerifiedEmail();
    }

    public function update(User $actor, Professional $professional): bool
    {
        return $professional->user_id === $actor->id;
    }
}
