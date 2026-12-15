<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Enums;

enum OrganizationType: string
{
    case Hospital = 'hospital';
    case Clinic = 'clinic';
    case DiagnosticCenter = 'diagnostic_center';
    case Pharmacy = 'pharmacy';
    case Laboratory = 'laboratory';
    case CareProvider = 'care_provider';
    case Telehealth = 'telehealth';

    /**
     * Organization types that operate a facility able to host appointments.
     */
    public function hostsFacilities(): bool
    {
        return in_array($this, [
            self::Hospital,
            self::Clinic,
            self::DiagnosticCenter,
            self::Laboratory,
        ], true);
    }
}
