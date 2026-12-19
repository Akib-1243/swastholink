<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Controllers;

use App\Modules\Finance\Estimates\Enums\EstimateStatus;
use App\Modules\Finance\Estimates\Models\Estimate;
use App\Modules\Finance\Estimates\Policies\EstimatePolicy;
use App\Modules\Finance\Estimates\Resources\EstimateResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a estimates. */
final class EstimateController
{
    public function __construct(
        private EstimatePolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is sent. */
    public function send(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), EstimateStatus::Sent);
        $this->audit->record($request, 'estimate.send', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is accepted. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), EstimateStatus::Accepted);
        $this->audit->record($request, 'estimate.accept', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is refused. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), EstimateStatus::Declined);
        $this->audit->record($request, 'estimate.decline', 'estimate', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Estimate
    {
        /** @var User $user */
        $user = $request->user();

        return Estimate::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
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
