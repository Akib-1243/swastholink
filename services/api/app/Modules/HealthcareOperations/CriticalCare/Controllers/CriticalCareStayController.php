<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Controllers;

use App\Modules\HealthcareOperations\CriticalCare\Actions\CreateCriticalCareStay;
use App\Modules\HealthcareOperations\CriticalCare\Enums\CriticalCareStayStatus;
use App\Modules\HealthcareOperations\CriticalCare\Models\CriticalCareStay;
use App\Modules\HealthcareOperations\CriticalCare\Policies\CriticalCareStayPolicy;
use App\Modules\HealthcareOperations\CriticalCare\Queries\CriticalCareStayQuery;
use App\Modules\HealthcareOperations\CriticalCare\Requests\StoreCriticalCareStayRequest;
use App\Modules\HealthcareOperations\CriticalCare\Resources\CriticalCareStayResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The time patients spend in critical care. */
final class CriticalCareStayController
{
    public function __construct(
        private CriticalCareStayQuery $stays,
        private CriticalCareStayPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(CriticalCareStayStatus::class)],
        ]);

        return Page::response($request, $this->stays->paginate($this->user($request), $filters, Page::size($request)), CriticalCareStayResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The patient leaves critical care. */
    public function end(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $stay = $this->find($request, $id);
        abort_unless($this->policy->end($this->user($request), $stay), 403, 'You may not end this critical care stay.');

        $stay->step($request->integer('version'), CriticalCareStayStatus::Ended, fn (): array => [
            'ended_at' => now(),
        ]);
        $this->audit->record($request, 'critical_care_stay.end', 'critical_care_stay', $stay->id);

        return $this->respond($request, $stay);
    }

    /** Starts critical care for an admitted patient, in a ward of the same hospital. */
    public function store(StoreCriticalCareStayRequest $request, CreateCriticalCareStay $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'critical_care_stay.create', 'critical_care_stay', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): CriticalCareStay
    {
        return $this->stays->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, CriticalCareStay $stay, int $status = 200): JsonResponse
    {
        return response()->json((new CriticalCareStayResource($stay))->resolve($request), $status);
    }
}
