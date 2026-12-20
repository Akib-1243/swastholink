<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Exceptions;

use RuntimeException;

/** The private AI service is disabled or could not be reached. */
final class IntelligenceUnavailableException extends RuntimeException
{
    public function __construct(string $message = 'The intelligence service is unavailable.')
    {
        parent::__construct($message);
    }
}
