<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Webhooks\Actions\CreateWebhookSubscription;
use App\Modules\SharedServices\Webhooks\Actions\RotateWebhookSecret;
use App\Modules\SharedServices\Webhooks\Enums\WebhookSubscriptionStatus;
use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use App\Modules\SharedServices\Webhooks\Policies\WebhookSubscriptionPolicy;
use App\Modules\SharedServices\Webhooks\Queries\WebhookSubscriptionQuery;
use App\Modules\SharedServices\Webhooks\Requests\StoreWebhookSubscriptionRequest;
use App\Modules\SharedServices\Webhooks\Resources\WebhookSubscriptionResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The webhook subscription records of a workspace: list, read, create and their steps. */
final class WebhookSubscriptionController
{
    public function __construct(
        private WebhookSubscriptionQuery $records,
        private WebhookSubscriptionPolicy $policy,
        private CreateWebhookSubscription $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, WebhookSubscriptionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreWebhookSubscriptionRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add webhook subscription records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), WebhookSubscriptionPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'webhook_subscription.create', 'webhook_subscription', $record->id);

        // The signing secret is shown this once; store it now.
        return response()->json((new WebhookSubscriptionResource($record->refresh()))->resolve($request) + ['secret' => $record->secret_encrypted], 201);
    }

    /** {id}/disable. */
    public function disable(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), WebhookSubscriptionStatus::Disabled);
        $this->audit->record($request, 'webhook_subscription.disable', 'webhook_subscription', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Enable: webhook. */
    public function enable(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), WebhookSubscriptionStatus::Active);
        $this->audit->record($request, 'webhook_subscription.enable', 'webhook_subscription', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Replaces the signing secret. The new one is shown this once. */
    public function rotateSecret(ChangeStatusRequest $request, RotateWebhookSecret $rotate, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $secret = $rotate->handle($record, $request->integer('version'));
        $this->audit->record($request, 'webhook_subscription.rotate_secret', 'webhook_subscription', $record->id);

        return response()->json((new WebhookSubscriptionResource($record->refresh()))->resolve($request) + ['secret' => $secret]);
    }

    private function find(Request $request, string $id): WebhookSubscription
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, WebhookSubscription $record, int $status = 200): JsonResponse
    {
        return response()->json((new WebhookSubscriptionResource($record))->resolve($request), $status);
    }
}
