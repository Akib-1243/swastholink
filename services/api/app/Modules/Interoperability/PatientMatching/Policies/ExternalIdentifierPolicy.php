<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Policies;

use App\Modules\Interoperability\PatientMatching\Models\ExternalIdentifier;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change an external identifier mapping (gap G-11).
 *
 * Managers of the connection's workspace change these records; readers may read them. A row reaches its workspace
 * through `connection_id system_connections`.
 *
 * @extends RecordPolicy<ExternalIdentifier>
 */
final class ExternalIdentifierPolicy extends RecordPolicy
{
    protected const array PATH = [['connection_id', 'system_connections']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['connection_id' => 'system_connections'];
}
