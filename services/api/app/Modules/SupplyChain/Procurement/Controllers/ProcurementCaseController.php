<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Procurement\Actions\CreateProcurementCase;
use App\Modules\SupplyChain\Procurement\Enums\ProcurementCaseStatus;
use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use App\Modules\SupplyChain\Procurement\Policies\ProcurementCasePolicy;
use App\Modules\SupplyChain\Procurement\Queries\ProcurementCaseQuery;
use App\Modules\SupplyChain\Procurement\Requests\StoreProcurementCaseRequest;
use App\Modules\SupplyChain\Procurement\Resources\ProcurementCaseResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The procurement case records of a workspace: list, read, create and their steps. */
final class ProcurementCaseController
{
    public function __construct(
        private ProcurementCaseQuery $records,
        private ProcurementCasePolicy $policy,
        private CreateProcurementCase $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ProcurementCaseResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreProcurementCaseRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add procurement case records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ProcurementCasePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'procurement_case.create', 'procurement_case', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is completed. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ProcurementCaseStatus::Completed);
        $this->audit->record($request, 'procurement_case.complete', 'procurement_case', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is withdrawn. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ProcurementCaseStatus::Cancelled);
        $this->audit->record($request, 'procurement_case.cancel', 'procurement_case', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): ProcurementCase
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ProcurementCase $record, int $status = 200): JsonResponse
    {
        return response()->json((new ProcurementCaseResource($record))->resolve($request), $status);
    }
}
