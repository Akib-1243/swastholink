<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Enums;

enum MedicationStatus: string
{
    case Active = 'active';
    case Retired = 'retired';
}
