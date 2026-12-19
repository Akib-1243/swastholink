<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Reporting\Controllers;

use App\Modules\Analytics\Reporting\Actions\CreateAnalyticsReportRun;
use App\Modules\Analytics\Reporting\Models\AnalyticsReportRun;
use App\Modules\Analytics\Reporting\Policies\AnalyticsReportRunPolicy;
use App\Modules\Analytics\Reporting\Queries\AnalyticsReportRunQuery;
use App\Modules\Analytics\Reporting\Requests\StoreAnalyticsReportRunRequest;
use App\Modules\Analytics\Reporting\Resources\AnalyticsReportRunResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The analytics report run records of a workspace: list, read, create. */
final class AnalyticsReportRunController
{
    public function __construct(
        private AnalyticsReportRunQuery $records,
        private AnalyticsReportRunPolicy $policy,
        private CreateAnalyticsReportRun $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, AnalyticsReportRunResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreAnalyticsReportRunRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add analytics report run records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), AnalyticsReportRunPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'analytics_report_run.create', 'analytics_report_run', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    private function find(Request $request, string $id): AnalyticsReportRun
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, AnalyticsReportRun $record, int $status = 200): JsonResponse
    {
        return response()->json((new AnalyticsReportRunResource($record))->resolve($request), $status);
    }
}
