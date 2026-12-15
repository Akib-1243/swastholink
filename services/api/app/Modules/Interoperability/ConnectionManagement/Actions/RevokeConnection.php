<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Actions;

use App\Modules\Interoperability\ConnectionManagement\Enums\ConnectionState;
use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;

/** Final: a new connection gets a new secret. Call inside a transaction. */
final class RevokeConnection
{
    public function handle(IntegrationConnection $connection): void
    {
        $connection->lockFresh();
        abort_if($connection->status === ConnectionState::Revoked, 409, 'This connection is already revoked.');
        $connection->update(['status' => ConnectionState::Revoked, 'credential_hash' => null, 'revoked_at' => now()]);
    }
}
