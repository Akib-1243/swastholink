<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Procedures\Enums;

enum ProcedureStatus: string
{
    case Completed = 'completed';
    case Stopped = 'stopped';
}
