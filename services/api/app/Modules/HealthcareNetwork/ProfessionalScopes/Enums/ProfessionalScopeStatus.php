<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Enums;

enum ProfessionalScopeStatus: string
{
    case Requested = 'requested';
    case Approved = 'approved';
    case Expired = 'expired';
    case Revoked = 'revoked';
}
