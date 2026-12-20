<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Policies;

use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and replay an inbound message (gap G-19).
 *
 * Managers of the workspace replay these records; readers may read them. A row reaches its workspace through
 * `connection_id system_connections`.
 *
 * @extends RecordPolicy<InboundMessage>
 */
final class InboundMessagePolicy extends RecordPolicy
{
    protected const array PATH = [['connection_id', 'system_connections']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['connection_id' => 'system_connections'];
}
