<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Fulfillment\Policies;

use App\Modules\HealthcareAccess\Fulfillment\Models\FulfillmentEvent;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a fulfillment event.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `order_item_id access_order_items` → `order_id access_orders`.
 *
 * @extends RecordPolicy<FulfillmentEvent>
 */
final class FulfillmentEventPolicy extends RecordPolicy
{

    protected const array PATH = [['order_item_id', 'access_order_items'], ['order_id', 'access_orders']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
