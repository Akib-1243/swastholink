<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Enums;

use App\Shared\Contracts\StepStatus;

enum ClinicalSafetyCaseStatus: string implements StepStatus
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Approved = 'approved';
    case Closed = 'closed';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::InReview],
            self::InReview => [self::Approved],
            self::Approved => [self::Closed],
            self::Closed => [],
        }, true);
    }
}
