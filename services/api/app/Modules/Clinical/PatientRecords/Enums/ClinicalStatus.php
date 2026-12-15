<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Enums;

/** Whether a diagnosis or allergy still applies to the patient. */
enum ClinicalStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Resolved = 'resolved';
}
