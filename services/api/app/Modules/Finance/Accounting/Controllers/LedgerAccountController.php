<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Controllers;

use App\Modules\Finance\Accounting\Actions\CreateLedgerAccount;
use App\Modules\Finance\Accounting\Enums\LedgerAccountStatus;
use App\Modules\Finance\Accounting\Models\LedgerAccount;
use App\Modules\Finance\Accounting\Policies\LedgerAccountPolicy;
use App\Modules\Finance\Accounting\Queries\LedgerAccountQuery;
use App\Modules\Finance\Accounting\Requests\StoreLedgerAccountRequest;
use App\Modules\Finance\Accounting\Resources\LedgerAccountResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The ledger account records of a workspace: list, read, create and their steps. */
final class LedgerAccountController
{
    public function __construct(
        private LedgerAccountQuery $records,
        private LedgerAccountPolicy $policy,
        private CreateLedgerAccount $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, LedgerAccountResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreLedgerAccountRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add ledger account records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), LedgerAccountPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'ledger_account.create', 'ledger_account', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is closed. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), LedgerAccountStatus::Closed);
        $this->audit->record($request, 'ledger_account.close', 'ledger_account', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): LedgerAccount
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, LedgerAccount $record, int $status = 200): JsonResponse
    {
        return response()->json((new LedgerAccountResource($record))->resolve($request), $status);
    }
}
