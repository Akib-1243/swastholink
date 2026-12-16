<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Enums;

enum AffiliationType: string
{
    case Owner = 'owner';
    case Employee = 'employee';
    case Visiting = 'visiting';
}
