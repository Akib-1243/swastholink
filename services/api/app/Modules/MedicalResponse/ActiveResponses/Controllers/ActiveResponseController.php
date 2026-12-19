<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Controllers;

use App\Modules\MedicalResponse\ActiveResponses\Actions\CreateActiveResponse;
use App\Modules\MedicalResponse\ActiveResponses\Enums\ActiveResponseStatus;
use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use App\Modules\MedicalResponse\ActiveResponses\Policies\ActiveResponsePolicy;
use App\Modules\MedicalResponse\ActiveResponses\Queries\ActiveResponseQuery;
use App\Modules\MedicalResponse\ActiveResponses\Requests\StoreActiveResponseRequest;
use App\Modules\MedicalResponse\ActiveResponses\Resources\ActiveResponseResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The active response records of a workspace: list, read, create and their steps. */
final class ActiveResponseController
{
    public function __construct(
        private ActiveResponseQuery $records,
        private ActiveResponsePolicy $policy,
        private CreateActiveResponse $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ActiveResponseResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreActiveResponseRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add active response records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ActiveResponsePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'active_response.create', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The response is dispatched. */
    public function dispatch(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Dispatched);
        $this->audit->record($request, 'active_response.dispatch', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response ends. */
    public function end(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Cancelled, fn (): array => [
            'ended_at' => now(),
        ]);
        $this->audit->record($request, 'active_response.cancel', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response arrives on scene. */
    public function arrive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::Transporting);
        $this->audit->record($request, 'active_response.transport', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The response is handed over. */
    public function handOver(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ActiveResponseStatus::HandedOver);
        $this->audit->record($request, 'active_response.hand_over', 'active_response', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): ActiveResponse
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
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
