<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Controllers;

use App\Modules\SupplyChain\Suppliers\Enums\SupplierStatus;
use App\Modules\SupplyChain\Suppliers\Models\Supplier;
use App\Modules\SupplyChain\Suppliers\Policies\SupplierPolicy;
use App\Modules\SupplyChain\Suppliers\Resources\SupplierResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a suppliers. */
final class SupplierController
{
    public function __construct(
        private SupplierPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SupplierStatus::Approved);
        $this->audit->record($request, 'supplier.approve', 'supplier', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    /** The record is suspended. */
    public function suspend(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SupplierStatus::Suspended);
        $this->audit->record($request, 'supplier.suspend', 'supplier', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Supplier
    {
        /** @var User $user */
        $user = $request->user();

        return Supplier::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Supplier $record, int $status = 200): JsonResponse
    {
        return response()->json((new SupplierResource($record))->resolve($request), $status);
    }
}
