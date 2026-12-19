<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Controllers;

use App\Modules\Finance\Estimates\Actions\CreateEstimate;
use App\Modules\Finance\Estimates\Enums\EstimateStatus;
use App\Modules\Finance\Estimates\Models\Estimate;
use App\Modules\Finance\Estimates\Policies\EstimatePolicy;
use App\Modules\Finance\Estimates\Queries\EstimateQuery;
use App\Modules\Finance\Estimates\Requests\StoreEstimateRequest;
use App\Modules\Finance\Estimates\Resources\EstimateResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The estimate records of a workspace: list, read, create and their steps. */
final class EstimateController
{
    public function __construct(
        private EstimateQuery $records,
        private EstimatePolicy $policy,
        private CreateEstimate $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'estimate.read', 'estimate', $record->id, workspaceId: $record->workspace_id);
        }

        return Page::response($request, $page, EstimateResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'estimate.read', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    public function store(StoreEstimateRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add estimate records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), EstimatePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'estimate.create', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is sent. */
    public function send(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), EstimateStatus::Sent);
        $this->audit->record($request, 'estimate.send', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is accepted. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), EstimateStatus::Accepted);
        $this->audit->record($request, 'estimate.accept', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is refused. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), EstimateStatus::Declined);
        $this->audit->record($request, 'estimate.decline', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Estimate
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Estimate $record, int $status = 200): JsonResponse
    {
        return response()->json((new EstimateResource($record))->resolve($request), $status);
    }
}
