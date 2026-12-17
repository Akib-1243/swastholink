<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Enums;

enum ParticipantStatus: string
{
    case Active = 'active';
    case Left = 'left';
}
