<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Enums;

enum MedicationReconciliationStatus: string
{
    case Draft = 'draft';
    case Completed = 'completed';
}
