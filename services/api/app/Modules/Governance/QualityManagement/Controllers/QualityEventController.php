<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Controllers;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\Governance\QualityManagement\Enums\CorrectiveActionStatus;
use App\Modules\Governance\QualityManagement\Enums\QualityEventStatus;
use App\Modules\Governance\QualityManagement\Models\CorrectiveAction;
use App\Modules\Governance\QualityManagement\Models\QualityEvent;
use App\Modules\Governance\QualityManagement\Policies\QualityEventPolicy;
use App\Modules\Governance\QualityManagement\Queries\QualityEventQuery;
use App\Modules\Governance\QualityManagement\Requests\StoreCorrectiveActionRequest;
use App\Modules\Governance\QualityManagement\Requests\StoreQualityEventRequest;
use App\Modules\Governance\QualityManagement\Resources\CorrectiveActionResource;
use App\Modules\Governance\QualityManagement\Resources\QualityEventResource;
use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * The quality events of a workspace, and the work they cause.
 */
final class QualityEventController
{
    public function __construct(
        private QualityEventQuery $events,
        private QualityEventPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(QualityEventStatus::class)],
        ]);

        return Page::response($request, $this->events->paginate($this->user($request), $filters, Page::size($request)), QualityEventResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreQualityEventRequest $request): JsonResponse
    {
        $workspaceId = $request->validated('workspaceId');
        abort_unless($this->policy->report($this->user($request), $workspaceId), 403, 'You may not report a quality event here.');

        $event = QualityEvent::query()->create([
            'workspace_id' => $workspaceId,
            'category' => $request->validated('category'),
            'title' => $request->validated('title'),
            'details' => $request->validated('details'),
            'occurred_at' => $request->validated('occurredAt'),
            'reported_by' => $this->user($request)->id,
            'status' => QualityEventStatus::Open->value,
        ]);
        $this->audit->record($request, 'quality_event.create', 'quality_event', $event->id, workspaceId: $event->workspace_id);

        return $this->respond($request, $event, 201);
    }

    /** The event is taken up for review. */
    public function review(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $event = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $event->workspace_id), 403, 'You may not review this quality event.');

        $event->step($request->integer('version'), QualityEventStatus::InReview);
        $this->audit->record($request, 'quality_event.review', 'quality_event', $event->id, workspaceId: $event->workspace_id);

        return $this->respond($request, $event);
    }

    /** The event is closed, which means the work it caused is done. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $event = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $event->workspace_id), 403, 'You may not close this quality event.');

        // An event is not closed while the work it caused is still open.
        $openActions = CorrectiveAction::query()
            ->where('quality_event_id', $event->id)
            ->whereIn('status', [CorrectiveActionStatus::Open->value, CorrectiveActionStatus::Done->value])
            ->exists();
        abort_if($openActions, 409, 'This quality event still has work that is not finished.');

        $event->step($request->integer('version'), QualityEventStatus::Closed);
        $this->audit->record($request, 'quality_event.close', 'quality_event', $event->id, workspaceId: $event->workspace_id);

        return $this->respond($request, $event);
    }

    /** The work that answers this event is started. */
    public function storeAction(StoreCorrectiveActionRequest $request, string $id): JsonResponse
    {
        $event = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $event->workspace_id), 403, 'You may not raise an action here.');

        $action = CorrectiveAction::query()->create([
            'quality_event_id' => $event->id,
            'title' => $request->validated('title'),
            'owner_id' => $request->validated('ownerId'),
            'due_on' => $request->validated('dueOn'),
            'status' => CorrectiveActionStatus::Open->value,
        ]);
        $this->audit->record($request, 'corrective_action.create', 'corrective_action', $action->id, workspaceId: $event->workspace_id);

        return response()->json((new CorrectiveActionResource($action))->resolve($request), 201);
    }

    /** The work is finished. */
    public function completeAction(ChangeStatusRequest $request, string $actionId): JsonResponse
    {
        $action = $this->findAction($request, $actionId);
        abort_unless($this->policy->manage($this->user($request), $this->workspaceOfAction($action)), 403, 'You may not complete this action.');

        $action->step($request->integer('version'), CorrectiveActionStatus::Done, fn (): array => [
            'completed_at' => now(),
        ]);
        $this->audit->record($request, 'corrective_action.complete', 'corrective_action', $action->id, workspaceId: $this->workspaceOfAction($action));

        return response()->json((new CorrectiveActionResource($action))->resolve($request));
    }

    /** Someone other than the owner checks the work. */
    public function verifyAction(ChangeStatusRequest $request, string $actionId): JsonResponse
    {
        $action = $this->findAction($request, $actionId);
        abort_unless($this->policy->manage($this->user($request), $this->workspaceOfAction($action)), 403, 'You may not verify this action.');

        // The owner of the work does not check their own work.
        abort_if((int) $action->owner_id === (int) $this->user($request)->id, 403, 'The owner of the action may not verify it.');

        $action->step($request->integer('version'), CorrectiveActionStatus::Verified, fn (): array => [
            'verified_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'corrective_action.verify', 'corrective_action', $action->id, workspaceId: $this->workspaceOfAction($action));

        return response()->json((new CorrectiveActionResource($action))->resolve($request));
    }

    /** The work is no longer needed. */
    public function cancelAction(ChangeStatusRequest $request, string $actionId): JsonResponse
    {
        $action = $this->findAction($request, $actionId);
        abort_unless($this->policy->manage($this->user($request), $this->workspaceOfAction($action)), 403, 'You may not cancel this action.');

        $action->step($request->integer('version'), CorrectiveActionStatus::Cancelled);
        $this->audit->record($request, 'corrective_action.cancel', 'corrective_action', $action->id, workspaceId: $this->workspaceOfAction($action));

        return response()->json((new CorrectiveActionResource($action))->resolve($request));
    }

    private function find(Request $request, string $id): QualityEvent
    {
        return $this->events->visibleTo($this->user($request))->findOrFail($id);
    }

    private function findAction(Request $request, string $id): CorrectiveAction
    {
        return $this->events->actionsVisibleTo($this->user($request))->findOrFail($id);
    }

    /** The workspace the action belongs to. */
    private function workspaceOfAction(CorrectiveAction $action): string
    {
        if ($action->quality_event_id !== null) {
            $workspaceId = QualityEvent::query()->whereKey($action->quality_event_id)->value('workspace_id');
            abort_if($workspaceId === null, 409, 'The quality event this action answers no longer exists.');

            return (string) $workspaceId;
        }

        if ($action->incident_id !== null) {
            $workspaceId = Incident::query()->whereKey($action->incident_id)->value('workspace_id');
            abort_if($workspaceId === null, 409, 'The incident this action answers no longer exists.');

            return (string) $workspaceId;
        }

        if ($action->risk_id !== null) {
            $workspaceId = RiskRegister::query()->whereKey($action->risk_id)->value('workspace_id');
            abort_if($workspaceId === null, 409, 'The risk this action answers no longer exists.');

            return (string) $workspaceId;
        }

        abort(409, 'This action does not answer anything.');
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, QualityEvent $event, int $status = 200): JsonResponse
    {
        return response()->json((new QualityEventResource($event))->resolve($request), $status);
    }
}
