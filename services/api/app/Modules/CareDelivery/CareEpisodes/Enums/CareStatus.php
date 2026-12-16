<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Enums;

/** Every status of a care record knows which status may follow it. */
interface CareStatus extends \BackedEnum
{
    public function canBecome(self $next): bool;
}
