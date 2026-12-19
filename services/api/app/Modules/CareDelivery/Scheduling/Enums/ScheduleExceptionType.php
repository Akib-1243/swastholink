<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Enums;

/**
 * Why a plan departs from its weekly rules.
 *
 * `closed` removes times the rules would otherwise produce, such as a holiday.
 * `extra_time` adds times the rules do not cover, such as an extra evening clinic.
 */
enum ScheduleExceptionType: string
{
    case Closed = 'closed';
    case ExtraTime = 'extra_time';
}
