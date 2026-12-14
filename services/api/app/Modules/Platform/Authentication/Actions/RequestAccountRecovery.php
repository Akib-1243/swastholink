<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Services\AccountRecoveryService;

/**
 * Start a password recovery for an address.
 */
final class RequestAccountRecovery
{
    public function __construct(
        private readonly AccountRecoveryService $recovery,
    ) {}

    /**
     * @return bool True when a recovery token was issued.
     */
    public function handle(string $email): bool
    {
        return $this->recovery->requestRecovery($email);
    }
}
