<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Enums;

enum IdentifierType: string
{
    case NationalId = 'national_id';
    case ProfessionalRegistration = 'professional_registration';
    case FacilityRegistration = 'facility_registration';
    case OrganizationRegistration = 'organization_registration';
    case Passport = 'passport';

    public function requiresVerification(): bool
    {
        return $this !== self::Passport;
    }
}
