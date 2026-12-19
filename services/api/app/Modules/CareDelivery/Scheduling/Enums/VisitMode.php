<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Enums;

/** How a patient and a professional meet. */
enum VisitMode: string
{
    case InPerson = 'in_person';
    case Video = 'video';
    case Home = 'home';
}
