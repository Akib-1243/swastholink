<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Enums;

enum DocumentScanStatus: string
{
    case Pending = 'pending';
    case Clean = 'clean';
    case Infected = 'infected';
    case Failed = 'failed';
}
