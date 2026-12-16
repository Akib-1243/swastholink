<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Enums;

enum AffiliationStatus: string
{
    case Requested = 'requested';
    case Active = 'active';
    case Ended = 'ended';
}
