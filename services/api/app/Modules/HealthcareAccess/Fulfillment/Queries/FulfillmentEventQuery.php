<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Fulfillment\Queries;

use App\Modules\HealthcareAccess\Fulfillment\Models\FulfillmentEvent;
use App\Modules\HealthcareAccess\Fulfillment\Policies\FulfillmentEventPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The fulfillment event records a user may see.
 *
 * @extends RecordQuery<FulfillmentEvent>
 */
final class FulfillmentEventQuery extends RecordQuery
{
    protected const array FILTERS = [
        'orderItemId' => 'order_item_id',
        'eventType' => 'event_type',
    ];

    protected const ?string SEARCH = null;

    public function __construct(FulfillmentEventPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return FulfillmentEvent::class;
    }
}
