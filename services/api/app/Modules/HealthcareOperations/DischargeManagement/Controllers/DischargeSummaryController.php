<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Controllers;

use App\Modules\HealthcareOperations\DischargeManagement\Actions\CreateDischargeSummary;
use App\Modules\HealthcareOperations\DischargeManagement\Enums\DischargeSummaryStatus;
use App\Modules\HealthcareOperations\DischargeManagement\Models\DischargeSummary;
use App\Modules\HealthcareOperations\DischargeManagement\Policies\DischargeSummaryPolicy;
use App\Modules\HealthcareOperations\DischargeManagement\Queries\DischargeSummaryQuery;
use App\Modules\HealthcareOperations\DischargeManagement\Requests\StoreDischargeSummaryRequest;
use App\Modules\HealthcareOperations\DischargeManagement\Requests\UpdateDischargeSummaryRequest;
use App\Modules\HealthcareOperations\DischargeManagement\Resources\DischargeSummaryResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The summaries written before a patient leaves the hospital. */
final class DischargeSummaryController
{
    public function __construct(
        private DischargeSummaryQuery $summaries,
        private DischargeSummaryPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(DischargeSummaryStatus::class)],
        ]);

        return Page::response($request, $this->summaries->paginate($this->user($request), $filters, Page::size($request)), DischargeSummaryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The summary is corrected while it is still a draft. */
    public function update(UpdateDischargeSummaryRequest $request, string $id): JsonResponse
    {
        $summary = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $summary), 403, 'You may not change this discharge summary.');

        // An approved summary is final.
        abort_if($summary->status === DischargeSummaryStatus::Approved, 409, 'An approved discharge summary is not changed again.');

        $summary->changeAtVersion($request->integer('version'), array_filter([
            'summary' => $request->validated('summary'),
            'follow_up_text' => $request->validated('followUpText'),
        ], static fn ($value): bool => $value !== null));
        $this->audit->record($request, 'discharge_summary.update', 'discharge_summary', $summary->id);

        return $this->respond($request, $summary);
    }

    /** The summary is final and the patient may leave. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $summary = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $summary), 403, 'You may not approve this discharge summary.');

        $summary->step($request->integer('version'), DischargeSummaryStatus::Approved, fn (): array => [
            'approved_by' => $this->user($request)->id,
            'approved_at' => now(),
        ]);
        $this->audit->record($request, 'discharge_summary.approve', 'discharge_summary', $summary->id);

        return $this->respond($request, $summary);
    }

    /** Drafts the discharge summary of a stay. It is a clinical note of the patient and needs the patient's consent. */
    public function store(StoreDischargeSummaryRequest $request, CreateDischargeSummary $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'discharge_summary.create', 'discharge_summary', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): DischargeSummary
    {
        return $this->summaries->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, DischargeSummary $summary, int $status = 200): JsonResponse
    {
        return response()->json((new DischargeSummaryResource($summary))->resolve($request), $status);
    }
}
