<?php

declare(strict_types=1);

namespace App\Modules\Finance\Commissions\Controllers;

use App\Modules\Finance\Commissions\Actions\CreateCommission;
use App\Modules\Finance\Commissions\Enums\CommissionStatus;
use App\Modules\Finance\Commissions\Models\Commission;
use App\Modules\Finance\Commissions\Policies\CommissionPolicy;
use App\Modules\Finance\Commissions\Queries\CommissionQuery;
use App\Modules\Finance\Commissions\Requests\StoreCommissionRequest;
use App\Modules\Finance\Commissions\Resources\CommissionResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The commission records of a workspace: list, read, create and their steps. */
final class CommissionController
{
    public function __construct(
        private CommissionQuery $records,
        private CommissionPolicy $policy,
        private CreateCommission $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, CommissionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreCommissionRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add commission records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), CommissionPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'commission.create', 'commission', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Settle: commission. */
    public function settle(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), CommissionStatus::Settled);
        $this->audit->record($request, 'commission.settle', 'commission', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Reverse: commission. */
    public function reverse(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), CommissionStatus::Reversed);
        $this->audit->record($request, 'commission.reverse', 'commission', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Commission
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Commission $record, int $status = 200): JsonResponse
    {
        return response()->json((new CommissionResource($record))->resolve($request), $status);
    }
}
