<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Actions;

use App\Modules\Interoperability\ConnectionManagement\Enums\ConnectionState;
use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\ConnectionManagement\Services\IntegrationCredentialService;

/** Call inside a transaction. */
final class ActivateConnection
{
    public function __construct(private IntegrationCredentialService $credentials) {}

    /** @return string The secret for the external system. It cannot be read again. */
    public function handle(IntegrationConnection $connection): string
    {
        $connection->lockFresh();
        abort_if($connection->status !== ConnectionState::Pending, 409, "This connection is already {$connection->status->value}.");

        [$secret, $digest] = $this->credentials->issue();
        $connection->update(['status' => ConnectionState::Active, 'credential_hash' => $digest, 'activated_at' => now()]);

        return $secret;
    }
}
