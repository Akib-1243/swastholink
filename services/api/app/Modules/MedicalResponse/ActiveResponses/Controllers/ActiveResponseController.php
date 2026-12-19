<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Controllers;

use App\Modules\MedicalResponse\ActiveResponses\Enums\ActiveResponseStatus;
use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use App\Modules\MedicalResponse\ActiveResponses\Policies\ActiveResponsePolicy;
use App\Modules\MedicalResponse\ActiveResponses\Resources\ActiveResponseResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a active responses. */
final class ActiveResponseController
{
    public function __construct(
        private ActiveResponsePolicy $policy,
        private AuditService $audit,
    ) {}

    /** The response is dispatched. */
    public function dispatch(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Dispatched);
        $this->audit->record($request, 'active_response.dispatch', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response arrives on scene. */
    public function arrive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::OnScene, fn (): array => [
            'on_scene_at' => now(),
        ]);
        $this->audit->record($request, 'active_response.arrive', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response begins transporting. */
    public function transport(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Transporting);
        $this->audit->record($request, 'active_response.transport', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response is handed over. */
    public function handOver(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::HandedOver);
        $this->audit->record($request, 'active_response.hand_over', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response ends. */
    public function end(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Ended, fn (): array => [
            'ended_at' => now(),
        ]);
        $this->audit->record($request, 'active_response.end', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is withdrawn. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Cancelled, fn (): array => [
            'ended_at' => now(),
        ]);
        $this->audit->record($request, 'active_response.cancel', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): ActiveResponse
    {
        /** @var User $user */
        $user = $request->user();

        return ActiveResponse::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ActiveResponse $record, int $status = 200): JsonResponse
    {
        return response()->json((new ActiveResponseResource($record))->resolve($request), $status);
    }
}
