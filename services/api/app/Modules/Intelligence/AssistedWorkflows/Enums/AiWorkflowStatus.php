<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The states an assisted workflow may be in.
 *
 * A workflow is drafted, approved when it may be used, and retired when it may
 * no longer be used. A retired workflow is kept, because the runs it produced
 * are part of the record.
 */
enum AiWorkflowStatus: string implements StepStatus
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Retired = 'retired';

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::Approved],
            self::Approved => [self::Retired],
            self::Retired => [],
        }, true);
    }
}
