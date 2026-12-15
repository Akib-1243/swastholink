<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Actions;

use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;

/** Also withdraws a request that nobody has answered. Consents are separate and stay as they are. */
final class RemoveConnection
{
    public function handle(Connection $connection): void
    {
        $connection->changeStatus(ConnectionStatus::Ended);
    }
}
