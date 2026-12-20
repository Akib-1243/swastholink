<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Enums;

/** The risk level attached to one bounded intelligence result. */
enum IntelligenceRiskLevel: string
{
    case Low = 'low';
    case Moderate = 'moderate';
    case High = 'high';

    public function requiresClinician(): bool
    {
        return $this !== self::Low;
    }
}
