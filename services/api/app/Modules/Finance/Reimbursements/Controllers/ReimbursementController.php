<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Controllers;

use App\Modules\Finance\Reimbursements\Actions\CreateReimbursement;
use App\Modules\Finance\Reimbursements\Enums\ReimbursementStatus;
use App\Modules\Finance\Reimbursements\Models\Reimbursement;
use App\Modules\Finance\Reimbursements\Policies\ReimbursementPolicy;
use App\Modules\Finance\Reimbursements\Queries\ReimbursementQuery;
use App\Modules\Finance\Reimbursements\Requests\StoreReimbursementRequest;
use App\Modules\Finance\Reimbursements\Resources\ReimbursementResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The reimbursement records of a workspace: list, read, create and their steps. */
final class ReimbursementController
{
    public function __construct(
        private ReimbursementQuery $records,
        private ReimbursementPolicy $policy,
        private CreateReimbursement $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ReimbursementResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreReimbursementRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add reimbursement records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ReimbursementPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'reimbursement.create', 'reimbursement', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Receive: reimbursement. */
    public function receive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ReimbursementStatus::Received, fn (): array => ['received_at' => now()]);
        $this->audit->record($request, 'reimbursement.receive', 'reimbursement', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Cancel: reimbursement. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ReimbursementStatus::Cancelled);
        $this->audit->record($request, 'reimbursement.cancel', 'reimbursement', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Reimbursement
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Reimbursement $record, int $status = 200): JsonResponse
    {
        return response()->json((new ReimbursementResource($record))->resolve($request), $status);
    }
}
