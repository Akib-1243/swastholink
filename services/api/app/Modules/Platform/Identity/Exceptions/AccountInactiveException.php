<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Exceptions;

use RuntimeException;

final class AccountInactiveException extends RuntimeException
{
    public function __construct(string $accountStatus)
    {
        parent::__construct("Account is not active (status: {$accountStatus}).");
    }
}
