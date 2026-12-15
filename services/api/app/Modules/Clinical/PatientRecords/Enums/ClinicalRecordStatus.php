<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Enums;

enum ClinicalRecordStatus: string
{
    case Final = 'final';
    case Amended = 'amended';
    /** Kept for history, but no longer to be relied on. Nothing can follow it. */
    case EnteredInError = 'entered_in_error';
}
