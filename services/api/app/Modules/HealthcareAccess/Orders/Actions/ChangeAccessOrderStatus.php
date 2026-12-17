<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Actions;

use App\Modules\HealthcareAccess\Orders\Enums\AccessOrderStatus;
use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use App\Modules\HealthcareAccess\Orders\Policies\AccessOrderPolicy;
use App\Modules\HealthcareAccess\Orders\Requests\ChangeAccessOrderStatusRequest;
use App\Modules\Platform\Identity\Models\User;

/**
 * Move an access order to its next state.
 *
 * The order is placed by the patient, accepted by the provider, and then
 * completed. It may be cancelled while it is still open, but a completed order
 * is a record of what was supplied, so it is never reopened.
 *
 * Call inside a transaction.
 */
final class ChangeAccessOrderStatus
{
    public function __construct(private AccessOrderPolicy $policy) {}

    /**
     * @param  AccessOrderStatus::Placed|AccessOrderStatus::Accepted|AccessOrderStatus::Completed|AccessOrderStatus::Cancelled  $status
     */
    public function handle(ChangeAccessOrderStatusRequest $request, AccessOrder $order, AccessOrderStatus $status): AccessOrder
    {
        /** @var User $actor */
        $actor = $request->user();

        abort_unless($this->policy->change($actor, $order), 403, 'You may not change this order.');

        if ($status === AccessOrderStatus::Cancelled) {
            abort_unless($this->policy->cancel($actor, $order), 403, 'Only the patient may cancel this order.');
        } else {
            abort_unless($this->policy->serve($actor, $order), 403, 'Only the provider may change this order.');
        }

        abort_unless($this->mayMove($order->status, $status), 409, 'This order cannot be moved to that state.');

        $order->changeAtVersion($request->integer('version'), ['status' => $status->value]);

        return $order;
    }

    private function mayMove(string $from, AccessOrderStatus $to): bool
    {
        $current = AccessOrderStatus::tryFrom($from);
        if ($current === null) {
            return false;
        }

        return match ($to) {
            AccessOrderStatus::Placed => $current === AccessOrderStatus::Draft,
            AccessOrderStatus::Accepted => $current === AccessOrderStatus::Placed,
            AccessOrderStatus::Completed => in_array($current, [AccessOrderStatus::Accepted, AccessOrderStatus::LegacyFulfilled], true),
            AccessOrderStatus::Cancelled => $current->isOpen(),
            default => false,
        };
    }
}
