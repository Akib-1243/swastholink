<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Controllers;

use App\Modules\Finance\Compensation\Actions\CreateCompensationEntry;
use App\Modules\Finance\Compensation\Enums\CompensationEntryStatus;
use App\Modules\Finance\Compensation\Models\CompensationEntry;
use App\Modules\Finance\Compensation\Policies\CompensationEntryPolicy;
use App\Modules\Finance\Compensation\Queries\CompensationEntryQuery;
use App\Modules\Finance\Compensation\Requests\StoreCompensationEntryRequest;
use App\Modules\Finance\Compensation\Resources\CompensationEntryResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The compensation entry records of a workspace: list, read, create and their steps. */
final class CompensationEntryController
{
    public function __construct(
        private CompensationEntryQuery $records,
        private CompensationEntryPolicy $policy,
        private CreateCompensationEntry $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, CompensationEntryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreCompensationEntryRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add compensation entry records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), CompensationEntryPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'compensation_entry.create', 'compensation_entry', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Approve: compensation entry. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), CompensationEntryStatus::Approved, fn (): array => ['approved_by' => $actor->id]);
        $this->audit->record($request, 'compensation_entry.approve', 'compensation_entry', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Pay: compensation entry. */
    public function pay(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), CompensationEntryStatus::Paid);
        $this->audit->record($request, 'compensation_entry.pay', 'compensation_entry', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Cancel: compensation entry. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), CompensationEntryStatus::Cancelled);
        $this->audit->record($request, 'compensation_entry.cancel', 'compensation_entry', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): CompensationEntry
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, CompensationEntry $record, int $status = 200): JsonResponse
    {
        return response()->json((new CompensationEntryResource($record))->resolve($request), $status);
    }
}
