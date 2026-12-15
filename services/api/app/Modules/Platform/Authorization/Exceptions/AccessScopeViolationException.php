<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Exceptions;

use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/** Rendered as a 403: the permission does not belong at the requested scope. */
final class AccessScopeViolationException extends AccessDeniedHttpException
{
    public function __construct(string $message = 'This permission cannot be given at that scope.')
    {
        parent::__construct($message);
    }
}
