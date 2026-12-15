<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Policies;

use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\PatientConnections\Queries\ProfessionalConnectionQuery;
use App\Modules\Platform\Identity\Models\User;

/** One side asks and the other side answers. Ending is open to everyone who can see the connection. */
final class ConnectionPolicy
{
    public function __construct(private ProfessionalConnectionQuery $connections) {}

    public function respond(User $actor, Connection $connection): bool
    {
        if ($connection->requested_by === $actor->id) {
            return false;
        }

        return $connection->requestedByPatient()
            ? $this->connections->forProvider($actor)->whereKey($connection->id)->exists()
            : $connection->patient?->user_id === $actor->id;
    }
}
