<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Exceptions;

use RuntimeException;

/** The actor may not act on this intelligence request or result. */
final class IntelligenceAuthorizationException extends RuntimeException
{
    public static function denied(): self
    {
        return new self('You may not act on this intelligence record.');
    }
}
