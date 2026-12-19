<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps a suppliers moves through.
 *
 * The values are the ones the table's status constraint allows. The allowed
 * moves are the ones the owner approved; they are proposed, not approved
 * policy, and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum SupplierStatus: string implements StepStatus
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Suspended = 'suspended';

    /** The steps a record may still be in. */
    public const OPEN = [self::Pending, self::Approved];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Pending => [self::Approved],
            self::Approved => [self::Suspended],
            self::Suspended => [],
        }, true);
    }
}
