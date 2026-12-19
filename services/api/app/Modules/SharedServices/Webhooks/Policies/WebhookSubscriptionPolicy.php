<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Policies;

use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a webhook subscription.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `connection_id system_connections`.
 *
 * @extends RecordPolicy<WebhookSubscription>
 */
final class WebhookSubscriptionPolicy extends RecordPolicy
{

    protected const array PATH = [['connection_id', 'system_connections']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['connection_id' => 'system_connections'];
}
