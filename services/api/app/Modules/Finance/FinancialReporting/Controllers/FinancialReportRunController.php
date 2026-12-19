<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Controllers;

use App\Modules\Finance\FinancialReporting\Actions\CreateFinancialReportRun;
use App\Modules\Finance\FinancialReporting\Models\FinancialReportRun;
use App\Modules\Finance\FinancialReporting\Policies\FinancialReportRunPolicy;
use App\Modules\Finance\FinancialReporting\Queries\FinancialReportRunQuery;
use App\Modules\Finance\FinancialReporting\Requests\StoreFinancialReportRunRequest;
use App\Modules\Finance\FinancialReporting\Resources\FinancialReportRunResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The financial report run records of a workspace: list, read, create. */
final class FinancialReportRunController
{
    public function __construct(
        private FinancialReportRunQuery $records,
        private FinancialReportRunPolicy $policy,
        private CreateFinancialReportRun $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, FinancialReportRunResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreFinancialReportRunRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add financial report run records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), FinancialReportRunPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'financial_report_run.create', 'financial_report_run', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    private function find(Request $request, string $id): FinancialReportRun
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FinancialReportRun $record, int $status = 200): JsonResponse
    {
        return response()->json((new FinancialReportRunResource($record))->resolve($request), $status);
    }
}
