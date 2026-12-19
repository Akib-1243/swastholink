<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Controllers;

use App\Modules\Finance\FinancialReconciliation\Actions\CreateFinancialReconciliation;
use App\Modules\Finance\FinancialReconciliation\Enums\FinancialReconciliationStatus;
use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use App\Modules\Finance\FinancialReconciliation\Policies\FinancialReconciliationPolicy;
use App\Modules\Finance\FinancialReconciliation\Queries\FinancialReconciliationQuery;
use App\Modules\Finance\FinancialReconciliation\Requests\StoreFinancialReconciliationRequest;
use App\Modules\Finance\FinancialReconciliation\Resources\FinancialReconciliationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The financial reconciliation records of a workspace: list, read, create and their steps. */
final class FinancialReconciliationController
{
    public function __construct(
        private FinancialReconciliationQuery $records,
        private FinancialReconciliationPolicy $policy,
        private CreateFinancialReconciliation $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, FinancialReconciliationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreFinancialReconciliationRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add financial reconciliation records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), FinancialReconciliationPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'financial_reconciliation.create', 'financial_reconciliation', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is closed. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        abort_unless($this->policy->separatesDuties($record, $user->id), 403, 'The person who prepared the reconciliation may not close it.');
        $record->step($request->integer('version'), FinancialReconciliationStatus::Closed, fn (): array => [
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);
        $this->audit->record($request, 'financial_reconciliation.close', 'financial_reconciliation', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): FinancialReconciliation
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FinancialReconciliation $record, int $status = 200): JsonResponse
    {
        return response()->json((new FinancialReconciliationResource($record))->resolve($request), $status);
    }
}
