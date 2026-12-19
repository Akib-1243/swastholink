<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Controllers;

use App\Modules\HealthcareOperations\OutpatientManagement\Actions\CreateOutpatientVisit;
use App\Modules\HealthcareOperations\OutpatientManagement\Enums\OutpatientVisitStatus;
use App\Modules\HealthcareOperations\OutpatientManagement\Models\OutpatientVisit;
use App\Modules\HealthcareOperations\OutpatientManagement\Policies\OutpatientVisitPolicy;
use App\Modules\HealthcareOperations\OutpatientManagement\Queries\OutpatientVisitQuery;
use App\Modules\HealthcareOperations\OutpatientManagement\Requests\ChangeOutpatientVisitRequest;
use App\Modules\HealthcareOperations\OutpatientManagement\Requests\StoreOutpatientVisitRequest;
use App\Modules\HealthcareOperations\OutpatientManagement\Resources\OutpatientVisitResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The visits patients make to an outpatient department. */
final class OutpatientVisitController
{
    public function __construct(
        private OutpatientVisitQuery $visits,
        private OutpatientVisitPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(OutpatientVisitStatus::class)],
        ]);

        return Page::response($request, $this->visits->paginate($this->user($request), $filters, Page::size($request)), OutpatientVisitResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The patient is seen. */
    public function start(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $visit = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $visit), 403, 'You may not start this visit.');

        $visit->step($request->integer('version'), OutpatientVisitStatus::InProgress);
        $this->audit->record($request, 'outpatient_visit.start', 'outpatient_visit', $visit->id);

        return $this->respond($request, $visit);
    }

    /** The patient leaves. */
    public function complete(ChangeOutpatientVisitRequest $request, string $id): JsonResponse
    {
        $visit = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $visit), 403, 'You may not complete this visit.');

        $visit->step($request->integer('version'), OutpatientVisitStatus::Completed, fn (): array => [
            'disposition' => $request->validated('disposition', 'home'),
        ]);
        $this->audit->record($request, 'outpatient_visit.complete', 'outpatient_visit', $visit->id);

        return $this->respond($request, $visit);
    }

    /** The visit will not go ahead. */
    public function cancel(ChangeOutpatientVisitRequest $request, string $id): JsonResponse
    {
        $visit = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $visit), 403, 'You may not cancel this visit.');

        $visit->step($request->integer('version'), OutpatientVisitStatus::Cancelled, fn (): array => [
            'disposition' => $request->validated('disposition', 'left'),
        ]);
        $this->audit->record($request, 'outpatient_visit.cancel', 'outpatient_visit', $visit->id);

        return $this->respond($request, $visit);
    }

    /** Opens an outpatient visit for an encounter, in a department of the same workspace. */
    public function store(StoreOutpatientVisitRequest $request, CreateOutpatientVisit $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'outpatient_visit.create', 'outpatient_visit', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): OutpatientVisit
    {
        return $this->visits->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, OutpatientVisit $visit, int $status = 200): JsonResponse
    {
        return response()->json((new OutpatientVisitResource($visit))->resolve($request), $status);
    }
}
