<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Enums;

/** The states a review may be in before it is published. */
enum ModerationStatus: string
{
    case Pending = 'pending';
    case Published = 'published';
    case Rejected = 'rejected';
}
