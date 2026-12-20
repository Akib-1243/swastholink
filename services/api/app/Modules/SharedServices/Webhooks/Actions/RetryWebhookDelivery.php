<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Actions;

use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use Illuminate\Support\Facades\DB;

/**
 * Re-queues a failed webhook delivery for a fresh run of attempts.
 *
 * The delivery goes back to pending with no attempts spent and the event it belongs to becomes due again, so the next
 * `outbox:dispatch` run sends it. A delivery that is not failed is refused with 409.
 */
final class RetryWebhookDelivery
{
    public function handle(WebhookDelivery $delivery): WebhookDelivery
    {
        abort_if($delivery->status !== WebhookDelivery::STATUS_FAILED, 409, 'Only a failed delivery can be retried.');

        DB::transaction(function () use ($delivery): void {
            $delivery->forceFill([
                'status' => WebhookDelivery::STATUS_PENDING,
                'attempts' => 0,
                'next_attempt_at' => null,
            ])->save();

            $event = $delivery->event()->lockForUpdate()->first();

            $event?->forceFill(['processed_at' => null, 'available_at' => now()])->save();
        });

        return $delivery->refresh();
    }
}
