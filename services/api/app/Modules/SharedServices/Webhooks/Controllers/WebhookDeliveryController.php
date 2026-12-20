<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Webhooks\Actions\RetryWebhookDelivery;
use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Modules\SharedServices\Webhooks\Policies\WebhookSubscriptionPolicy;
use App\Modules\SharedServices\Webhooks\Resources\WebhookDeliveryResource;
use App\Shared\Http\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The dead-letter view of webhook deliveries: list, read and retry the failed ones of the workspaces the caller manages. */
final class WebhookDeliveryController
{
    public function __construct(
        private WebhookSubscriptionPolicy $subscriptions,
        private RetryWebhookDelivery $retryDelivery,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::in([
                WebhookDelivery::STATUS_PENDING, WebhookDelivery::STATUS_DELIVERED, WebhookDelivery::STATUS_FAILED,
            ])],
            'subscriptionId' => ['sometimes', 'nullable', 'uuid'],
        ]);

        $page = $this->visibleTo($this->user($request))
            ->with(['event', 'subscription'])
            ->when($filters['status'] ?? null, fn (Builder $query, mixed $status) => $query->where('status', $status))
            ->when($filters['subscriptionId'] ?? null, fn (Builder $query, mixed $id) => $query->where('subscription_id', $id))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate(Page::size($request));

        return Page::response($request, $page, WebhookDeliveryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $delivery = $this->visibleTo($this->user($request))->with(['event', 'subscription'])->findOrFail($id);

        return response()->json((new WebhookDeliveryResource($delivery))->resolve($request));
    }

    /** Re-queues a failed delivery; the next outbox:dispatch run sends it again. */
    public function retry(Request $request, string $id): JsonResponse
    {
        $delivery = $this->visibleTo($this->user($request))->findOrFail($id);
        $delivery = $this->retryDelivery->handle($delivery);
        $this->audit->record($request, 'webhook_delivery.retry', 'webhook_delivery', $delivery->id);

        return response()->json((new WebhookDeliveryResource($delivery->load(['event', 'subscription'])))->resolve($request));
    }

    /**
     * A delivery belongs to a subscription through `subscription_id`; the caller sees the deliveries of the
     * subscriptions they may manage, reached through the subscription's workspace.
     *
     * @return Builder<WebhookDelivery>
     */
    private function visibleTo(User $actor): Builder
    {
        $ids = $this->subscriptions->manageable(WebhookSubscription::query(), $actor)->pluck('id')->all();

        return WebhookDelivery::query()->whereIn('subscription_id', $ids);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
