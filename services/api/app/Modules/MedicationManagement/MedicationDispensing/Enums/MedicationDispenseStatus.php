<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum MedicationDispenseStatus: string implements CareStatus
{
    case Completed = 'completed';
    case Returned = 'returned';
    case EnteredInError = 'entered_in_error';

    public function canBecome(CareStatus $next): bool
    {
        return $this === self::Completed && $next !== self::Completed;
    }
}
