<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Controllers;

use App\Modules\Finance\Settlements\Actions\CreateSettlement;
use App\Modules\Finance\Settlements\Enums\SettlementStatus;
use App\Modules\Finance\Settlements\Models\Settlement;
use App\Modules\Finance\Settlements\Policies\SettlementPolicy;
use App\Modules\Finance\Settlements\Queries\SettlementQuery;
use App\Modules\Finance\Settlements\Requests\StoreSettlementRequest;
use App\Modules\Finance\Settlements\Resources\SettlementResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The settlement records of a workspace: list, read, create and their steps. */
final class SettlementController
{
    public function __construct(
        private SettlementQuery $records,
        private SettlementPolicy $policy,
        private CreateSettlement $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, SettlementResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreSettlementRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add settlement records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), SettlementPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'settlement.create', 'settlement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is marked received. */
    public function receive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), SettlementStatus::Reconciled);
        $this->audit->record($request, 'settlement.reconcile', 'settlement', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Settlement
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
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
