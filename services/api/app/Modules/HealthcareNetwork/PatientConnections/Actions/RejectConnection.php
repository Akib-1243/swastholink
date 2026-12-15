<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Actions;

use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\PatientConnections\Policies\ConnectionPolicy;
use App\Modules\Platform\Identity\Models\User;

/** The answer is final; the other side may send a new request. */
final class RejectConnection
{
    public function __construct(private ConnectionPolicy $policy) {}

    public function handle(User $actor, Connection $connection): void
    {
        abort_unless($this->policy->respond($actor, $connection), 403);
        $connection->changeStatus(ConnectionStatus::Rejected);
    }
}
