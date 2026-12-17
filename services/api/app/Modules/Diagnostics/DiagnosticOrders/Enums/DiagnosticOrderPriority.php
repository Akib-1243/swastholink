<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Enums;

enum DiagnosticOrderPriority: string
{
    case Routine = 'routine';
    case Urgent = 'urgent';
    case Stat = 'stat';
}
