<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Exceptions;

use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Rendered as a 409: the change does not fit what is assigned now. */
final class InvalidRoleAssignmentException extends ConflictHttpException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
