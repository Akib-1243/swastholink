<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Enums;

enum SafetyAlertSeverity: string
{
    case Information = 'information';
    case Warning = 'warning';
    case Serious = 'serious';
}
