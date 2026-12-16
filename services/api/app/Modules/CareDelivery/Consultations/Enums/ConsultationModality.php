<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Enums;

enum ConsultationModality: string
{
    case InPerson = 'in_person';
    case Video = 'video';
    case Home = 'home';
}
