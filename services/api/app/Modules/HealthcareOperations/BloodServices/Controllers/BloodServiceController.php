<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Controllers;

use App\Modules\HealthcareOperations\BloodServices\Actions\CreateBloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Enums\BloodCrossmatchStatus;
use App\Modules\HealthcareOperations\BloodServices\Enums\BloodRequestStatus;
use App\Modules\HealthcareOperations\BloodServices\Enums\BloodUnitStatus;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodCrossmatch;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodUnit;
use App\Modules\HealthcareOperations\BloodServices\Policies\BloodServicePolicy;
use App\Modules\HealthcareOperations\BloodServices\Queries\BloodUnitQuery;
use App\Modules\HealthcareOperations\BloodServices\Requests\IssueBloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Requests\MatchBloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Requests\StoreBloodRequestRequest;
use App\Modules\HealthcareOperations\BloodServices\Requests\StoreBloodUnitRequest;
use App\Modules\HealthcareOperations\BloodServices\Requests\TransfuseBloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Resources\BloodCrossmatchResource;
use App\Modules\HealthcareOperations\BloodServices\Resources\BloodRequestResource;
use App\Modules\HealthcareOperations\BloodServices\Resources\BloodUnitResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Shared\Clinical\HospitalWriteGuard;

/** The units of blood, the requests for them, and the tests that join them. */
final class BloodServiceController
{
    public function __construct(
        private BloodUnitQuery $blood,
        private BloodServicePolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(BloodUnitStatus::class)],
        ]);

        return Page::response($request, $this->blood->paginateUnits($this->user($request), $filters, Page::size($request)), BloodUnitResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respondUnit($request, $this->findUnit($request, $id));
    }

    /** A unit of blood is collected and put into quarantine. */
    public function store(StoreBloodUnitRequest $request, HospitalWriteGuard $guard): JsonResponse
    {
        // Only someone who works in the workspace may add a unit to its blood bank.
        $guard->actsIn($this->user($request), $request->validated('workspaceId'));
        $unit = BloodUnit::query()->create([
            'workspace_id' => $request->validated('workspaceId'),
            'unit_code' => $request->validated('unitCode'),
            'component' => $request->validated('component'),
            'blood_group' => $request->validated('bloodGroup'),
            'rh' => $request->validated('rh'),
            'collected_at' => $request->validated('collectedAt'),
            'expires_at' => $request->validated('expiresAt'),
            'status' => BloodUnitStatus::Quarantine->value,
        ]);
        $this->audit->record($request, 'blood_unit.create', 'blood_unit', $unit->id, workspaceId: $unit->workspace_id);

        return $this->respondUnit($request, $unit, 201);
    }

    /** A unit of blood is tested against a request. */
    public function match(MatchBloodRequest $request, string $id): JsonResponse
    {
        $bloodRequest = $this->findRequest($request, $id);
        abort_unless($this->policy->manageRequest($this->user($request), $bloodRequest), 403, 'You may not match this blood request.');

        $unit = BloodUnit::query()->findOrFail($request->validated('unitId'));
        abort_unless($this->policy->manageUnit($this->user($request), $unit), 403, 'You may not use this blood unit.');
        abort_if($unit->workspace_id !== $bloodRequest->workspace_id, 409, 'The unit and the request belong to different workspaces.');
        abort_if($unit->status !== BloodUnitStatus::Available, 409, 'Only an available unit may be matched.');

        $crossmatch = BloodCrossmatch::query()->create([
            'request_id' => $bloodRequest->id,
            'unit_id' => $unit->id,
            'tested_by' => $this->user($request)->id,
            'result' => $request->validated('result', 'compatible'),
            'tested_at' => now(),
            'status' => BloodCrossmatchStatus::Tested->value,
        ]);

        // The unit is now held for this request, so it may not be used elsewhere.
        $unit->step($unit->version, BloodUnitStatus::Reserved);

        $bloodRequest->step($request->integer('version'), BloodRequestStatus::Matched);
        $this->audit->record($request, 'blood_request.match', 'blood_request', $bloodRequest->id, workspaceId: $bloodRequest->workspace_id);

        return $this->respondRequest($request, $bloodRequest);
    }

    /** The unit of blood is issued to the patient. */
    public function issue(IssueBloodRequest $request, string $id): JsonResponse
    {
        $bloodRequest = $this->findRequest($request, $id);
        abort_unless($this->policy->manageRequest($this->user($request), $bloodRequest), 403, 'You may not issue this blood request.');

        $crossmatch = BloodCrossmatch::query()->whereKey($request->validated('crossmatchId'))->firstOrFail();
        abort_if($crossmatch->request_id !== $bloodRequest->id, 409, 'The crossmatch belongs to another request.');

        $unit = BloodUnit::query()->findOrFail($crossmatch->unit_id);
        abort_if($unit->status !== BloodUnitStatus::Reserved, 409, 'Only a reserved unit may be issued.');

        $crossmatch->step($crossmatch->version, BloodCrossmatchStatus::Issued, fn (): array => [
            'issued_at' => now(),
            'issued_by' => $this->user($request)->id,
        ]);
        $unit->step($unit->version, BloodUnitStatus::Issued);

        $bloodRequest->step($request->integer('version'), BloodRequestStatus::Issued);
        $this->audit->record($request, 'blood_request.issue', 'blood_request', $bloodRequest->id, workspaceId: $bloodRequest->workspace_id);

        return $this->respondRequest($request, $bloodRequest);
    }

    /** The transfusion is done. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $bloodRequest = $this->findRequest($request, $id);
        abort_unless($this->policy->manageRequest($this->user($request), $bloodRequest), 403, 'You may not complete this blood request.');

        $bloodRequest->step($request->integer('version'), BloodRequestStatus::Completed);
        $this->audit->record($request, 'blood_request.complete', 'blood_request', $bloodRequest->id, workspaceId: $bloodRequest->workspace_id);

        return $this->respondRequest($request, $bloodRequest);
    }

    /** The request is not wanted. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $bloodRequest = $this->findRequest($request, $id);
        abort_unless($this->policy->manageRequest($this->user($request), $bloodRequest), 403, 'You may not cancel this blood request.');

        $bloodRequest->step($request->integer('version'), BloodRequestStatus::Cancelled);
        $this->audit->record($request, 'blood_request.cancel', 'blood_request', $bloodRequest->id, workspaceId: $bloodRequest->workspace_id);

        return $this->respondRequest($request, $bloodRequest);
    }

    /** A unit of blood is released back to the pool. */
    public function release(ChangeStatusRequest $request, string $unitId): JsonResponse
    {
        $unit = $this->findUnit($request, $unitId);
        abort_unless($this->policy->manageUnit($this->user($request), $unit), 403, 'You may not release this blood unit.');

        $unit->step($request->integer('version'), BloodUnitStatus::Available);
        $this->audit->record($request, 'blood_unit.release', 'blood_unit', $unit->id, workspaceId: $unit->workspace_id);

        return $this->respondUnit($request, $unit);
    }

    /** A unit of blood is no longer usable. */
    public function discard(ChangeStatusRequest $request, string $unitId): JsonResponse
    {
        $unit = $this->findUnit($request, $unitId);
        abort_unless($this->policy->manageUnit($this->user($request), $unit), 403, 'You may not discard this blood unit.');

        $unit->step($request->integer('version'), BloodUnitStatus::Discarded);
        $this->audit->record($request, 'blood_unit.discard', 'blood_unit', $unit->id, workspaceId: $unit->workspace_id);

        return $this->respondUnit($request, $unit);
    }

    /** The unit of blood is given to the patient. */
    public function transfuse(TransfuseBloodRequest $request, string $crossmatchId): JsonResponse
    {
        $crossmatch = $this->findCrossmatch($request, $crossmatchId);
        abort_unless($this->policy->manageCrossmatch($this->user($request), $crossmatch), 403, 'You may not transfuse this crossmatch.');

        $unit = BloodUnit::query()->findOrFail($crossmatch->unit_id);
        abort_if($unit->status !== BloodUnitStatus::Issued, 409, 'Only an issued unit may be transfused.');

        $crossmatch->step($crossmatch->version, BloodCrossmatchStatus::Transfused);
        $unit->step($unit->version, BloodUnitStatus::Transfused);

        $this->audit->record($request, 'blood_crossmatch.transfuse', 'blood_crossmatch', $crossmatch->id);

        return $this->respondCrossmatch($request, $crossmatch);
    }

    /** The unit of blood is returned to the bank. */
    public function return(ChangeStatusRequest $request, string $crossmatchId): JsonResponse
    {
        $crossmatch = $this->findCrossmatch($request, $crossmatchId);
        abort_unless($this->policy->manageCrossmatch($this->user($request), $crossmatch), 403, 'You may not return this crossmatch.');

        $crossmatch->step($crossmatch->version, BloodCrossmatchStatus::Returned);

        // The unit goes back to the pool, unless it was already given to the patient.
        $unit = BloodUnit::query()->findOrFail($crossmatch->unit_id);
        if ($unit->status === BloodUnitStatus::Reserved || $unit->status === BloodUnitStatus::Issued) {
            $unit->step($unit->version, BloodUnitStatus::Available);
        }

        $this->audit->record($request, 'blood_crossmatch.return', 'blood_crossmatch', $crossmatch->id);

        return $this->respondCrossmatch($request, $crossmatch);
    }

    /** Asks the blood bank for blood for a patient. */
    public function storeBloodRequest(StoreBloodRequestRequest $request, CreateBloodRequest $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'blood_request.create', 'blood_request', $record->id, workspaceId: $workspaceId);

        return $this->respondRequest($request, $record, 201);
    }

    private function findUnit(Request $request, string $id): BloodUnit
    {
        return $this->blood->visibleUnitsTo($this->user($request))->findOrFail($id);
    }

    private function findRequest(Request $request, string $id): BloodRequest
    {
        return $this->blood->visibleRequestsTo($this->user($request))->findOrFail($id);
    }

    private function findCrossmatch(Request $request, string $id): BloodCrossmatch
    {
        return $this->blood->visibleCrossmatchesTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respondUnit(Request $request, BloodUnit $unit, int $status = 200): JsonResponse
    {
        return response()->json((new BloodUnitResource($unit))->resolve($request), $status);
    }

    private function respondRequest(Request $request, BloodRequest $bloodRequest, int $status = 200): JsonResponse
    {
        return response()->json((new BloodRequestResource($bloodRequest))->resolve($request), $status);
    }

    private function respondCrossmatch(Request $request, BloodCrossmatch $crossmatch, int $status = 200): JsonResponse
    {
        return response()->json((new BloodCrossmatchResource($crossmatch))->resolve($request), $status);
    }
}
