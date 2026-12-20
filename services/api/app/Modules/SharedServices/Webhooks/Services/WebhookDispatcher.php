<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Services;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use App\Modules\SharedServices\Webhooks\Enums\WebhookSubscriptionStatus;
use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Delivers due outbox events to active webhook subscriptions (gap G-10).
 *
 * Run from the scheduler (`outbox:dispatch`, every minute). One delivery row
 * exists per (subscription, event); the unique key makes a second run reuse
 * the row instead of sending the event twice. A failed attempt is retried
 * with backoff until MAX_ATTEMPTS, then marked failed. An event is marked
 * processed once every delivery for it is delivered or failed.
 *
 * An event with an organisation scope (`organization_id`) reaches only subscriptions
 * whose connection sits in a workspace of that organisation; an unscoped event
 * reaches every active subscription of its event type.
 */
final class WebhookDispatcher
{
    public const int MAX_ATTEMPTS = 5;

    /** Seconds before the next attempt after the 1st, 2nd, 3rd and 4th failure. */
    private const array BACKOFF = [60, 300, 900, 3600];

    private const int TIMEOUT_SECONDS = 10;

    /**
     * @return array{events: int, deliveries: int, delivered: int, failed: int, retried: int, skipped: int}
     */
    public function dispatchDue(int $limit = 50): array
    {
        $limit = max(1, min($limit, 500));
        $summary = ['events' => 0, 'deliveries' => 0, 'delivered' => 0, 'failed' => 0, 'retried' => 0, 'skipped' => 0];

        $ids = OutboxEvent::query()->due()->orderBy('available_at')->orderBy('id')->limit($limit)->pluck('id')->all();

        foreach ($ids as $id) {
            $event = $this->prepare((string) $id);

            if ($event === null) {
                continue;
            }

            $summary['events']++;
            $this->deliver($event, $summary);
        }

        return $summary;
    }

    /**
     * Locks the event, creates the deliveries for its active subscribers, and
     * says whether there is anything to send.
     */
    private function prepare(string $id): ?OutboxEvent
    {
        return DB::transaction(function () use ($id): ?OutboxEvent {
            $event = OutboxEvent::query()->whereKey($id)->lockForUpdate()->first();

            if ($event === null || $event->processed_at !== null || $event->available_at->isFuture()) {
                return null;
            }

            $subscriptions = WebhookSubscription::query()
                ->where('event_type', $event->event_type)
                ->where('status', WebhookSubscriptionStatus::Active->value)
                ->when($event->organization_id !== null, fn (Builder $query) => $query->whereExists(function ($exists) use ($event): void {
                    // A scoped event reaches only connections that sit in a workspace of the event's organisation.
                    $exists->selectRaw('1')->from('system_connections')
                        ->join('workspaces', 'workspaces.id', '=', 'system_connections.workspace_id')
                        ->whereColumn('system_connections.id', 'webhook_subscriptions.connection_id')
                        ->where('workspaces.organization_id', $event->organization_id);
                }))
                ->get();

            foreach ($subscriptions as $subscription) {
                WebhookDelivery::query()->firstOrCreate(
                    ['subscription_id' => $subscription->id, 'outbox_event_id' => $event->id],
                    ['status' => WebhookDelivery::STATUS_PENDING],
                );
            }

            if (! WebhookDelivery::query()->where('outbox_event_id', $event->id)->exists()) {
                // No active subscriber for this event type: nothing to deliver.
                $event->forceFill(['processed_at' => now(), 'attempts' => $event->attempts + 1])->save();

                return null;
            }

            return $event;
        });
    }

    /**
     * @param  array{events: int, deliveries: int, delivered: int, failed: int, retried: int, skipped: int}  $summary
     */
    private function deliver(OutboxEvent $event, array &$summary): void
    {
        $deliveries = WebhookDelivery::query()
            ->where('outbox_event_id', $event->id)
            ->where('status', WebhookDelivery::STATUS_PENDING)
            ->get();

        foreach ($deliveries as $delivery) {
            if ($delivery->next_attempt_at !== null && $delivery->next_attempt_at->isFuture()) {
                $summary['skipped']++;

                continue;
            }

            $subscription = WebhookSubscription::query()->find($delivery->subscription_id);

            if ($subscription === null || $subscription->status !== WebhookSubscriptionStatus::Active) {
                $summary['skipped']++;

                continue;
            }

            $summary['deliveries']++;
            $this->attempt($event, $delivery, $subscription, $summary);
        }

        $pending = WebhookDelivery::query()
            ->where('outbox_event_id', $event->id)
            ->where('status', WebhookDelivery::STATUS_PENDING)
            ->exists();

        $event->forceFill([
            'attempts' => $event->attempts + 1,
            'processed_at' => $pending ? null : now(),
            'last_error_code' => $pending ? 'awaiting_delivery' : null,
        ])->save();
    }

    /**
     * @param  array{events: int, deliveries: int, delivered: int, failed: int, retried: int, skipped: int}  $summary
     */
    private function attempt(OutboxEvent $event, WebhookDelivery $delivery, WebhookSubscription $subscription, array &$summary): void
    {
        $body = json_encode([
            'id' => $event->id,
            'type' => $event->event_type,
            'subject' => ['type' => $event->subject_type, 'id' => $event->subject_id],
            'data' => $event->payload,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        $responseCode = null;

        try {
            $response = Http::withHeaders([
                'X-Webhook-Id' => $event->id,
                'X-Webhook-Event' => $event->event_type,
                'X-Webhook-Delivery' => $delivery->id,
                'X-Webhook-Timestamp' => (string) now()->getTimestamp(),
                'X-Signature' => 'sha256='.hash_hmac('sha256', $body, $subscription->secret_encrypted),
                'User-Agent' => 'SwasthoLink-Webhook/1',
            ])->timeout(self::TIMEOUT_SECONDS)->withBody($body, 'application/json')->post($subscription->target_url);

            $responseCode = $response->status();
        } catch (Throwable) {
            $responseCode = null;
        }

        $attempts = $delivery->attempts + 1;

        if ($responseCode !== null && $responseCode >= 200 && $responseCode < 300) {
            $delivery->forceFill([
                'attempts' => $attempts,
                'response_code' => $responseCode,
                'status' => WebhookDelivery::STATUS_DELIVERED,
                'delivered_at' => now(),
                'next_attempt_at' => null,
            ])->save();
            $summary['delivered']++;

            return;
        }

        $failed = $attempts >= self::MAX_ATTEMPTS;

        $delivery->forceFill([
            'attempts' => $attempts,
            'response_code' => $responseCode,
            'status' => $failed ? WebhookDelivery::STATUS_FAILED : WebhookDelivery::STATUS_PENDING,
            'next_attempt_at' => $failed ? null : now()->addSeconds(self::BACKOFF[min($attempts - 1, count(self::BACKOFF) - 1)]),
        ])->save();

        $summary[$failed ? 'failed' : 'retried']++;
    }
}
