<?php

declare(strict_types=1);

namespace App\Shared\Contracts;

/** Every status knows which status may follow it. */
interface StepStatus extends \BackedEnum
{
    public function canBecome(self $next): bool;
}
