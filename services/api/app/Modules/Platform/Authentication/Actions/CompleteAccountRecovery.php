<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Enums\AccountRecoveryStatus;
use App\Modules\Platform\Authentication\Services\AccountRecoveryService;

/**
 * Finish a password recovery by consuming the recovery token.
 */
final class CompleteAccountRecovery
{
    public function __construct(
        private readonly AccountRecoveryService $recovery,
    ) {}

    /**
     * @return AccountRecoveryStatus The outcome of the attempt.
     */
    public function handle(string $email, string $token, string $password): AccountRecoveryStatus
    {
        return $this->recovery->statusFor(
            $this->recovery->resetPassword($email, $token, $password),
        );
    }
}
