<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Policies;

use App\Modules\Platform\Identity\Models\User;

/** Licence details are private. The owner works with their own; reviewers use verification requests. */
final class CredentialPolicy
{
    public function create(User $actor): bool
    {
        return $actor->hasVerifiedEmail() && $actor->professional()->exists();
    }
}
