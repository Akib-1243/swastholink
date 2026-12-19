<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a financial report run. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum FinancialReportRunStatus: string implements StepStatus
{
    case Queued = 'queued';
    case Running = 'running';
    case Completed = 'completed';
    case Failed = 'failed';

    /** The steps a record may still be in. */
    public const OPEN = [self::Queued, self::Running];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Queued => [],
            self::Running => [],
            self::Completed => [],
            self::Failed => [],
        }, true);
    }
}
