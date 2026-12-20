<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Policies;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Models\PatientIdentifier;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may see or change a patient's identifiers.
 *
 * Identifiers are owned by the patient. A platform reviewer with a read
 * capability may list the masked identifiers; the full value, recording,
 * retiring and verification stay with the owner or a platform verifier.
 */
final class PatientIdentifierPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function viewAny(User $user, Patient $patient): bool
    {
        return $this->owns($user, $patient) || $this->mayReview($user);
    }

    public function view(User $user, PatientIdentifier $identifier): bool
    {
        return $this->owns($user, $identifier->patient) || $this->mayReview($user);
    }

    public function create(User $user, Patient $patient): bool
    {
        return $this->owns($user, $patient);
    }

    public function reveal(User $user, PatientIdentifier $identifier): bool
    {
        return $this->owns($user, $identifier->patient);
    }

    public function verify(User $user, PatientIdentifier $identifier): bool
    {
        return $this->capabilities->hasPlatformCapability($user, 'verification.review');
    }

    public function retire(User $user, PatientIdentifier $identifier): bool
    {
        return $this->owns($user, $identifier->patient);
    }

    private function owns(User $user, ?Patient $patient): bool
    {
        return $patient !== null && $patient->user_id !== null && $patient->user_id === $user->id;
    }

    private function mayReview(User $user): bool
    {
        return $this->capabilities->hasPlatformCapability($user, 'verification.read.scoped')
            || $this->capabilities->hasPlatformCapability($user, 'audit.read.scoped');
    }
}
