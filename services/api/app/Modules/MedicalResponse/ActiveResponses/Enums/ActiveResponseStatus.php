<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a active responses moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ActiveResponseStatus: string implements StepStatus
{
    case Accepted = 'accepted';
    case Dispatched = 'dispatched';
    case OnScene = 'on_scene';
    case Transporting = 'transporting';
    case HandedOver = 'handed_over';
    case Ended = 'ended';
    case Cancelled = 'cancelled';

    /** The steps a record may still be in. */
    public const OPEN = [self::Accepted, self::Dispatched, self::OnScene, self::Transporting, self::HandedOver];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Accepted => [self::Dispatched, self::Cancelled],
            self::Dispatched => [self::OnScene, self::Cancelled],
            self::OnScene => [self::Transporting, self::Cancelled],
            self::Transporting => [self::HandedOver, self::Cancelled],
            self::HandedOver => [self::Ended],
            self::Ended => [],
            self::Cancelled => [],
        }, true);
    }
}
