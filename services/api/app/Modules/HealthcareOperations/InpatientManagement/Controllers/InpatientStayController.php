<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Controllers;

use App\Modules\HealthcareOperations\InpatientManagement\Actions\CreateInpatientStay;
use App\Modules\HealthcareOperations\InpatientManagement\Enums\InpatientStayStatus;
use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Modules\HealthcareOperations\InpatientManagement\Policies\InpatientStayPolicy;
use App\Modules\HealthcareOperations\InpatientManagement\Queries\InpatientStayQuery;
use App\Modules\HealthcareOperations\InpatientManagement\Requests\DischargeInpatientStayRequest;
use App\Modules\HealthcareOperations\InpatientManagement\Requests\StoreInpatientStayRequest;
use App\Modules\HealthcareOperations\InpatientManagement\Resources\InpatientStayResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The stays patients have in a hospital. */
final class InpatientStayController
{
    public function __construct(
        private InpatientStayQuery $stays,
        private InpatientStayPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(InpatientStayStatus::class)],
        ]);

        return Page::response($request, $this->stays->paginate($this->user($request), $filters, Page::size($request)), InpatientStayResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The patient leaves the hospital. */
    public function discharge(DischargeInpatientStayRequest $request, string $id): JsonResponse
    {
        $stay = $this->find($request, $id);
        abort_unless($this->policy->discharge($this->user($request), $stay), 403, 'You may not discharge this stay.');

        $stay->step($request->integer('version'), InpatientStayStatus::Discharged, fn (): array => [
            'discharged_at' => now(),
            'discharge_type' => $request->validated('dischargeType', 'home'),
        ]);
        $this->audit->record($request, 'inpatient_stay.discharge', 'inpatient_stay', $stay->id, workspaceId: $stay->workspace_id);

        return $this->respond($request, $stay);
    }

    /** The stay will not happen. */
    public function cancel(DischargeInpatientStayRequest $request, string $id): JsonResponse
    {
        $stay = $this->find($request, $id);
        abort_unless($this->policy->discharge($this->user($request), $stay), 403, 'You may not cancel this stay.');

        // The patient never left, so there is no discharge time; only the way
        // the stay ended is recorded.
        $stay->step($request->integer('version'), InpatientStayStatus::Cancelled, fn (): array => [
            'discharge_type' => 'cancelled',
        ]);
        $this->audit->record($request, 'inpatient_stay.cancel', 'inpatient_stay', $stay->id, workspaceId: $stay->workspace_id);

        return $this->respond($request, $stay);
    }

    /** Admits a patient to a facility of the workspace. A patient has one open stay in a workspace. */
    public function store(StoreInpatientStayRequest $request, CreateInpatientStay $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'inpatient_stay.create', 'inpatient_stay', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): InpatientStay
    {
        return $this->stays->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, InpatientStay $stay, int $status = 200): JsonResponse
    {
        return response()->json((new InpatientStayResource($stay))->resolve($request), $status);
    }
}
