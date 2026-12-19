<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Distribution\Actions\CreateDistributionOrder;
use App\Modules\SupplyChain\Distribution\Enums\DistributionOrderStatus;
use App\Modules\SupplyChain\Distribution\Models\DistributionOrder;
use App\Modules\SupplyChain\Distribution\Policies\DistributionOrderPolicy;
use App\Modules\SupplyChain\Distribution\Queries\DistributionOrderQuery;
use App\Modules\SupplyChain\Distribution\Requests\StoreDistributionOrderRequest;
use App\Modules\SupplyChain\Distribution\Resources\DistributionOrderResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The distribution order records of a workspace: list, read, create and their steps. */
final class DistributionOrderController
{
    public function __construct(
        private DistributionOrderQuery $records,
        private DistributionOrderPolicy $policy,
        private CreateDistributionOrder $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, DistributionOrderResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreDistributionOrderRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add distribution order records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), DistributionOrderPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'distribution_order.create', 'distribution_order', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Approve: distribution order. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), DistributionOrderStatus::Approved);
        $this->audit->record($request, 'distribution_order.approve', 'distribution_order', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Dispatch: distribution order. */
    public function dispatch(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), DistributionOrderStatus::Dispatched, fn (): array => ['dispatched_at' => now()]);
        $this->audit->record($request, 'distribution_order.dispatch', 'distribution_order', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Deliver: distribution order. */
    public function deliver(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), DistributionOrderStatus::Delivered, fn (): array => ['delivered_at' => now()]);
        $this->audit->record($request, 'distribution_order.deliver', 'distribution_order', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Cancel: distribution order. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), DistributionOrderStatus::Cancelled);
        $this->audit->record($request, 'distribution_order.cancel', 'distribution_order', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): DistributionOrder
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, DistributionOrder $record, int $status = 200): JsonResponse
    {
        return response()->json((new DistributionOrderResource($record))->resolve($request), $status);
    }
}
