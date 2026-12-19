<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Controllers;

use App\Modules\Finance\Payables\Enums\PayableStatus;
use App\Modules\Finance\Payables\Models\Payable;
use App\Modules\Finance\Payables\Policies\PayablePolicy;
use App\Modules\Finance\Payables\Resources\PayableResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a payables. */
final class PayableController
{
    public function __construct(
        private PayablePolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PayableStatus::Approved, fn (): array => [
            'approved_by' => $user->id,
        ]);
        $this->audit->record($request, 'payable.approve', 'payable', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is paid in full. */
    public function pay(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PayableStatus::Paid, fn (): array => [
            'paid_minor' => $record->amount_minor,
        ]);
        $this->audit->record($request, 'payable.pay', 'payable', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is withdrawn. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PayableStatus::Cancelled);
        $this->audit->record($request, 'payable.cancel', 'payable', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Payable
    {
        /** @var User $user */
        $user = $request->user();

        return Payable::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Payable $record, int $status = 200): JsonResponse
    {
        return response()->json((new PayableResource($record))->resolve($request), $status);
    }
}
