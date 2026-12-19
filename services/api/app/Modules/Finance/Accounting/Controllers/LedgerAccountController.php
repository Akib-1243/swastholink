<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Controllers;

use App\Modules\Finance\Accounting\Enums\LedgerAccountStatus;
use App\Modules\Finance\Accounting\Models\LedgerAccount;
use App\Modules\Finance\Accounting\Policies\LedgerAccountPolicy;
use App\Modules\Finance\Accounting\Resources\LedgerAccountResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a ledger accounts. */
final class LedgerAccountController
{
    public function __construct(
        private LedgerAccountPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is closed. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), LedgerAccountStatus::Closed);
        $this->audit->record($request, 'ledger_account.close', 'ledger_account', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): LedgerAccount
    {
        /** @var User $user */
        $user = $request->user();

        return LedgerAccount::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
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
