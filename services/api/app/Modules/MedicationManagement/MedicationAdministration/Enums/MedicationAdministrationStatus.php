<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Enums;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;

enum MedicationAdministrationStatus: string implements CareStatus
{
    case Scheduled = 'scheduled';
    case Given = 'given';
    case Missed = 'missed';
    case Refused = 'refused';
    case EnteredInError = 'entered_in_error';

    public function canBecome(CareStatus $next): bool
    {
        return in_array($next, match ($this) {
            self::Scheduled => [self::Given, self::Missed, self::Refused, self::EnteredInError],
            self::Given, self::Missed, self::Refused => [self::EnteredInError],
            self::EnteredInError => [],
        }, true);
    }
}
