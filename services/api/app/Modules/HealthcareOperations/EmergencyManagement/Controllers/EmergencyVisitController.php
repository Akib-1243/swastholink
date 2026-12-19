<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Controllers;

use App\Modules\HealthcareOperations\EmergencyManagement\Actions\CreateEmergencyVisit;
use App\Modules\HealthcareOperations\EmergencyManagement\Enums\EmergencyVisitStatus;
use App\Modules\HealthcareOperations\EmergencyManagement\Models\EmergencyVisit;
use App\Modules\HealthcareOperations\EmergencyManagement\Policies\EmergencyVisitPolicy;
use App\Modules\HealthcareOperations\EmergencyManagement\Queries\EmergencyVisitQuery;
use App\Modules\HealthcareOperations\EmergencyManagement\Requests\StoreEmergencyVisitRequest;
use App\Modules\HealthcareOperations\EmergencyManagement\Resources\EmergencyVisitResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The arrivals at the emergency department. */
final class EmergencyVisitController
{
    public function __construct(
        private EmergencyVisitQuery $visits,
        private EmergencyVisitPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(EmergencyVisitStatus::class)],
        ]);

        return Page::response($request, $this->visits->paginate($this->user($request), $filters, Page::size($request)), EmergencyVisitResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The patient is treated. */
    public function start(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $visit = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $visit), 403, 'You may not start this visit.');

        $visit->step($request->integer('version'), EmergencyVisitStatus::InTreatment);
        $this->audit->record($request, 'emergency_visit.start', 'emergency_visit', $visit->id);

        return $this->respond($request, $visit);
    }

    /** The patient leaves or is admitted. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $visit = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $visit), 403, 'You may not complete this visit.');

        $visit->step($request->integer('version'), EmergencyVisitStatus::Completed);
        $this->audit->record($request, 'emergency_visit.complete', 'emergency_visit', $visit->id);

        return $this->respond($request, $visit);
    }

    /** Records a patient arriving at the emergency department. Triage follows as its own step. */
    public function store(StoreEmergencyVisitRequest $request, CreateEmergencyVisit $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'emergency_visit.create', 'emergency_visit', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): EmergencyVisit
    {
        return $this->visits->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, EmergencyVisit $visit, int $status = 200): JsonResponse
    {
        return response()->json((new EmergencyVisitResource($visit))->resolve($request), $status);
    }
}
