<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Contracts;

use App\Modules\Platform\Identity\Models\User;

interface IdentityReader
{
    /**
     * Determine whether the user participates in the platform as a patient.
     */
    public function isPatient(User $user): bool;

    /**
     * Determine whether the user participates in the platform as a professional.
     */
    public function isProfessional(User $user): bool;

    /**
     * Determine whether the user participates in the platform as an organization member.
     */
    public function isOrganizationMember(User $user): bool;

    /**
     * The participation kinds currently held by the user.
     *
     * @return list<string>
     */
    public function participationKinds(User $user): array;
}
