<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Reconciliation\Controllers;

use App\Modules\Interoperability\Reconciliation\Enums\ExchangeReconciliationStatus;
use App\Modules\Interoperability\Reconciliation\Models\ExchangeReconciliation;
use App\Modules\Interoperability\Reconciliation\Policies\ExchangeReconciliationPolicy;
use App\Modules\Interoperability\Reconciliation\Queries\ExchangeReconciliationQuery;
use App\Modules\Interoperability\Reconciliation\Resources\ExchangeReconciliationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The exchange reconciliation records of a workspace: list, read and their steps. */
final class ExchangeReconciliationController
{
    public function __construct(
        private ExchangeReconciliationQuery $records,
        private ExchangeReconciliationPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ExchangeReconciliationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    /** Resolve: exchange difference. */
    public function resolve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ExchangeReconciliationStatus::Resolved, fn (): array => ['resolved_at' => now()]);
        $this->audit->record($request, 'exchange_reconciliation.resolve', 'exchange_reconciliation', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ExchangeReconciliation
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ExchangeReconciliation $record, int $status = 200): JsonResponse
    {
        return response()->json((new ExchangeReconciliationResource($record))->resolve($request), $status);
    }
}
