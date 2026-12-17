<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Enums;

enum ImmunizationStatus: string
{
    case Completed = 'completed';
    /** The vaccine was due but was not given. */
    case NotDone = 'not_done';
}
