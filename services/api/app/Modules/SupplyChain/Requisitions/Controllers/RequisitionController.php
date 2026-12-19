<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Requisitions\Actions\CreateRequisition;
use App\Modules\SupplyChain\Requisitions\Enums\RequisitionStatus;
use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use App\Modules\SupplyChain\Requisitions\Policies\RequisitionPolicy;
use App\Modules\SupplyChain\Requisitions\Queries\RequisitionQuery;
use App\Modules\SupplyChain\Requisitions\Requests\StoreRequisitionRequest;
use App\Modules\SupplyChain\Requisitions\Resources\RequisitionResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The requisition records of a workspace: list, read, create and their steps. */
final class RequisitionController
{
    public function __construct(
        private RequisitionQuery $records,
        private RequisitionPolicy $policy,
        private CreateRequisition $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, RequisitionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreRequisitionRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add requisition records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), RequisitionPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'requisition.create', 'requisition', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is handed to whoever decides it. */
    public function submit(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), RequisitionStatus::Submitted);
        $this->audit->record($request, 'requisition.submit', 'requisition', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        abort_unless($this->policy->separatesDuties($record, $user->id), 403, 'The person who asked for the requisition may not decide it.');
        $record->step($request->integer('version'), RequisitionStatus::Approved, fn (): array => [
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);
        $this->audit->record($request, 'requisition.approve', 'requisition', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is refused. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        abort_unless($this->policy->separatesDuties($record, $user->id), 403, 'The person who asked for the requisition may not decide it.');
        $record->step($request->integer('version'), RequisitionStatus::Declined, fn (): array => [
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);
        $this->audit->record($request, 'requisition.decline', 'requisition', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is withdrawn. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), RequisitionStatus::Cancelled);
        $this->audit->record($request, 'requisition.cancel', 'requisition', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Requisition
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Requisition $record, int $status = 200): JsonResponse
    {
        return response()->json((new RequisitionResource($record))->resolve($request), $status);
    }
}
