<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Enums;

/** What the reviewer recommends. Changing the membership itself stays a separate, deliberate step. */
enum AccessReviewDecision: string
{
    case Keep = 'keep';
    case Reduce = 'reduce';
    case Remove = 'remove';
}
