<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Controllers;

use App\Modules\Finance\FinancialReconciliation\Enums\FinancialReconciliationStatus;
use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use App\Modules\Finance\FinancialReconciliation\Policies\FinancialReconciliationPolicy;
use App\Modules\Finance\FinancialReconciliation\Resources\FinancialReconciliationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a financial reconciliations. */
final class FinancialReconciliationController
{
    public function __construct(
        private FinancialReconciliationPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is closed. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        abort_unless($this->policy->separatesDuties($record, $user->id), 403, 'The person who prepared the reconciliation may not close it.');
        $record->step($request->integer('version'), FinancialReconciliationStatus::Closed, fn (): array => [
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);
        $this->audit->record($request, 'financial_reconciliation.close', 'financial_reconciliation', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): FinancialReconciliation
    {
        /** @var User $user */
        $user = $request->user();

        return FinancialReconciliation::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FinancialReconciliation $record, int $status = 200): JsonResponse
    {
        return response()->json((new FinancialReconciliationResource($record))->resolve($request), $status);
    }
}
