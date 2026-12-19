<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a webhook subscription. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum WebhookSubscriptionStatus: string implements StepStatus
{
    case Active = 'active';
    case Paused = 'paused';
    case Disabled = 'disabled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Active, self::Paused, self::Disabled];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Active => [self::Disabled],
            self::Paused => [self::Disabled, self::Active],
            self::Disabled => [self::Active],
        }, true);
    }
}
