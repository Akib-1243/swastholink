<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Services\AccountRecoveryService;

/**
 * Reset a password from a recovery token.
 *
 * A reset revokes every session of the account, not just the ones held by the
 * person resetting it — the point of a recovery flow is that the previous
 * holder of the credentials loses access.
 */
final class ResetUserPassword
{
    public function __construct(
        private readonly AccountRecoveryService $recovery,
    ) {}

    public function handle(string $email, string $token, string $password): bool
    {
        return $this->recovery->resetPassword($email, $token, $password);
    }
}
