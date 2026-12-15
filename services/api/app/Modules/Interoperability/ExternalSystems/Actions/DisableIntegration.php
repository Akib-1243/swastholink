<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Actions;

use App\Modules\Interoperability\ConnectionManagement\Actions\RevokeConnection;
use App\Modules\Interoperability\ExternalSystems\Enums\IntegrationStatus;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;

/** Stops a system for good and revokes its open connection. Call inside a transaction. */
final class DisableIntegration
{
    public function __construct(private RevokeConnection $revoke) {}

    public function handle(ExternalSystem $system): void
    {
        ExternalSystem::query()->whereKey($system->id)->lockForUpdate()->sole();
        $system->refresh();
        abort_if($system->status === IntegrationStatus::Disabled, 409, 'This system is already disabled.');

        $system->changeAtVersion($system->version, ['status' => IntegrationStatus::Disabled]);
        foreach ($system->connections()->open()->get() as $connection) {
            $this->revoke->handle($connection);
        }
    }
}
