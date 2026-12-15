<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Enums;

/** How far the laboratory is. Corrections are kept by the record itself. */
enum DiagnosticResultStatus: string
{
    case Preliminary = 'preliminary';
    case Final = 'final';
}
