<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Enums;

use App\Shared\Contracts\StepStatus;

/**
 * The steps of a content page. The values are the ones the table allows, in the order a record lives
 * through them. A record moves forward only; it may be stopped from any open
 * step. The moves follow the approved operations and are recorded in docs/verification/OPEN_GAPS.md.
 */
enum ContentPagePublicationStatus: string implements StepStatus
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Published = 'published';
    case Archived = 'archived';

    /** The steps a record may still be in. */
    public const OPEN = [self::Draft, self::InReview, self::Published];

    public function canBecome(StepStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Draft => [self::InReview, self::Published, self::Archived],
            self::InReview => [self::Draft, self::Published, self::Archived],
            self::Published => [self::Draft, self::Archived],
            self::Archived => [],
        }, true);
    }
}
