<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums;

enum CredentialStatus: string
{
    case Unverified = 'unverified';
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';
    case Revoked = 'revoked';

    /** A draft can be sent for review, and a rejected credential can be sent again. */
    public function canBeSubmitted(): bool
    {
        return $this === self::Unverified || $this === self::Rejected;
    }
}
