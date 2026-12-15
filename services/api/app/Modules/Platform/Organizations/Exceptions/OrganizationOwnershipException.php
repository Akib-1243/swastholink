<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Exceptions;

use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Rendered as a 409: the new owner cannot take over as things stand. */
final class OrganizationOwnershipException extends ConflictHttpException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
