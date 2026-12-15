<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Exceptions;

use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Rendered as a 409 problem response. */
final class OrganizationMembershipConflictException extends ConflictHttpException
{
    public function __construct()
    {
        parent::__construct('This person already has a membership in the workspace.');
    }
}
