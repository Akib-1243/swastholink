<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Enums;

enum EncounterStatus: string
{
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
