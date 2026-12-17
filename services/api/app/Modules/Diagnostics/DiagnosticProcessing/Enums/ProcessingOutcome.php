<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Enums;

enum ProcessingOutcome: string
{
    case Passed = 'passed';
    case Failed = 'failed';
    case Information = 'information';
}
