<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Enums;

enum ContactTopic: string
{
    case General = 'general';
    case Partner = 'partner';
    case Press = 'press';
    case Career = 'career';
    case Other = 'other';
}
