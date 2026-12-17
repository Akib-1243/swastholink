<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Enums;

enum QualityOutcome: string
{
    case Approved = 'approved';
    case Returned = 'returned';
}
