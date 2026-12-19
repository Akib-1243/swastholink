<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Controllers;

use App\Modules\Finance\Settlements\Enums\SettlementStatus;
use App\Modules\Finance\Settlements\Models\Settlement;
use App\Modules\Finance\Settlements\Policies\SettlementPolicy;
use App\Modules\Finance\Settlements\Resources\SettlementResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a settlements. */
final class SettlementController
{
    public function __construct(
        private SettlementPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is marked received. */
    public function receive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SettlementStatus::Received, fn (): array => [
            'settled_at' => now(),
        ]);
        $this->audit->record($request, 'settlement.receive', 'settlement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is reconciled. */
    public function reconcile(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SettlementStatus::Reconciled);
        $this->audit->record($request, 'settlement.reconcile', 'settlement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Settlement
    {
        /** @var User $user */
        $user = $request->user();

        return Settlement::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Settlement $record, int $status = 200): JsonResponse
    {
        return response()->json((new SettlementResource($record))->resolve($request), $status);
    }
}
