<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Enums;

enum ReconciliationPoint: string
{
    case Admission = 'admission';
    case Transfer = 'transfer';
    case Discharge = 'discharge';
    case Visit = 'visit';
}
