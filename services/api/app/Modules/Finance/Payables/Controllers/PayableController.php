<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Controllers;

use App\Modules\Finance\Payables\Actions\CreatePayable;
use App\Modules\Finance\Payables\Enums\PayableStatus;
use App\Modules\Finance\Payables\Models\Payable;
use App\Modules\Finance\Payables\Policies\PayablePolicy;
use App\Modules\Finance\Payables\Queries\PayableQuery;
use App\Modules\Finance\Payables\Requests\StorePayableRequest;
use App\Modules\Finance\Payables\Resources\PayableResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The payable records of a workspace: list, read, create and their steps. */
final class PayableController
{
    public function __construct(
        private PayableQuery $records,
        private PayablePolicy $policy,
        private CreatePayable $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, PayableResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StorePayableRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add payable records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), PayablePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'payable.create', 'payable', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is approved. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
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
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), PayableStatus::Cancelled);
        $this->audit->record($request, 'payable.cancel', 'payable', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Payable
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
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
