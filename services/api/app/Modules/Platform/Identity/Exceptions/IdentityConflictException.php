<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Exceptions;

use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Rendered as a 409: the two accounts cannot safely be treated as one person. */
final class IdentityConflictException extends ConflictHttpException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
