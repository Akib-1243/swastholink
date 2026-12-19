<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Controllers;

use App\Modules\SupplyChain\Procurement\Enums\ProcurementCaseStatus;
use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use App\Modules\SupplyChain\Procurement\Policies\ProcurementCasePolicy;
use App\Modules\SupplyChain\Procurement\Resources\ProcurementCaseResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a procurement cases. */
final class ProcurementCaseController
{
    public function __construct(
        private ProcurementCasePolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is completed. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ProcurementCaseStatus::Completed);
        $this->audit->record($request, 'procurement_case.complete', 'procurement_case', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is withdrawn. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ProcurementCaseStatus::Cancelled);
        $this->audit->record($request, 'procurement_case.cancel', 'procurement_case', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): ProcurementCase
    {
        /** @var User $user */
        $user = $request->user();

        return ProcurementCase::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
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
