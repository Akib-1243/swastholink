<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Enums;

/** The states a report about a review may be in. */
enum ReviewReportStatus: string
{
    case Open = 'open';
    case Upheld = 'upheld';
    case Dismissed = 'dismissed';
}
