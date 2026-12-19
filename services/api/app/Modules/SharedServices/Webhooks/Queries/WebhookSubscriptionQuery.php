<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Queries;

use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Modules\SharedServices\Webhooks\Policies\WebhookSubscriptionPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The webhook subscription records a user may see.
 *
 * @extends RecordQuery<WebhookSubscription>
 */
final class WebhookSubscriptionQuery extends RecordQuery
{
    protected const array FILTERS = [
        'connectionId' => 'connection_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(WebhookSubscriptionPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return WebhookSubscription::class;
    }
}
