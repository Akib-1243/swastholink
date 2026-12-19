<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Controllers;

use App\Modules\HealthcareOperations\AdmissionManagement\Actions\CreateAdmissionRequest;
use App\Modules\HealthcareOperations\AdmissionManagement\Enums\AdmissionRequestStatus;
use App\Modules\HealthcareOperations\AdmissionManagement\Models\AdmissionRequest;
use App\Modules\HealthcareOperations\AdmissionManagement\Policies\AdmissionRequestPolicy;
use App\Modules\HealthcareOperations\AdmissionManagement\Queries\AdmissionRequestQuery;
use App\Modules\HealthcareOperations\AdmissionManagement\Requests\AdmitAdmissionRequest;
use App\Modules\HealthcareOperations\AdmissionManagement\Requests\StoreAdmissionRequestRequest;
use App\Modules\HealthcareOperations\AdmissionManagement\Resources\AdmissionRequestResource;
use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The requests to admit a patient to a hospital. */
final class AdmissionRequestController
{
    public function __construct(
        private AdmissionRequestQuery $requests,
        private AdmissionRequestPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(AdmissionRequestStatus::class)],
        ]);

        return Page::response($request, $this->requests->paginate($this->user($request), $filters, Page::size($request)), AdmissionRequestResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The request is agreed and the patient may be admitted. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $admission = $this->find($request, $id);
        abort_unless($this->policy->decide($this->user($request), $admission), 403, 'You may not approve this admission request.');

        // The person who asked for the admission does not decide it.
        abort_if($admission->requested_by === $this->user($request)->id, 403, 'The person who asked for the admission may not decide it.');

        $admission->step($request->integer('version'), AdmissionRequestStatus::Approved, fn (): array => [
            'decided_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'admission_request.approve', 'admission_request', $admission->id, workspaceId: $admission->workspace_id);

        return $this->respond($request, $admission);
    }

    /** The request will not be agreed. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $admission = $this->find($request, $id);
        abort_unless($this->policy->decide($this->user($request), $admission), 403, 'You may not decline this admission request.');

        // The person who asked for the admission does not decide it.
        abort_if($admission->requested_by === $this->user($request)->id, 403, 'The person who asked for the admission may not decide it.');

        $admission->step($request->integer('version'), AdmissionRequestStatus::Declined, fn (): array => [
            'decided_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'admission_request.decline', 'admission_request', $admission->id, workspaceId: $admission->workspace_id);

        return $this->respond($request, $admission);
    }

    /** The patient is admitted. */
    public function admit(AdmitAdmissionRequest $request, string $id): JsonResponse
    {
        $admission = $this->find($request, $id);
        abort_unless($this->policy->decide($this->user($request), $admission), 403, 'You may not admit on this request.');

        // The stay named must be the stay for this patient in this workspace,
        // so a request cannot be admitted into somebody else's admission.
        $stay = InpatientStay::query()->findOrFail($request->validated('stayId'));
        abort_unless(
            $stay->patient_id === $admission->patient_id && $stay->workspace_id === $admission->workspace_id,
            409,
            'The stay named is not a stay for this patient in this workspace.',
        );

        $admission->step($request->integer('version'), AdmissionRequestStatus::Admitted, fn (): array => [
            'decided_by' => $this->user($request)->id,
            'stay_id' => $stay->id,
        ]);
        $this->audit->record($request, 'admission_request.admit', 'admission_request', $admission->id, workspaceId: $admission->workspace_id);

        return $this->respond($request, $admission);
    }

    /** The request will not go ahead. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $admission = $this->find($request, $id);
        abort_unless($this->policy->decide($this->user($request), $admission), 403, 'You may not cancel this admission request.');

        $admission->step($request->integer('version'), AdmissionRequestStatus::Cancelled);
        $this->audit->record($request, 'admission_request.cancel', 'admission_request', $admission->id, workspaceId: $admission->workspace_id);

        return $this->respond($request, $admission);
    }

    /** Asks for a patient to be admitted. The person who asks is recorded and may not decide it later. */
    public function store(StoreAdmissionRequestRequest $request, CreateAdmissionRequest $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'admission_request.create', 'admission_request', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): AdmissionRequest
    {
        return $this->requests->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, AdmissionRequest $admission, int $status = 200): JsonResponse
    {
        return response()->json((new AdmissionRequestResource($admission))->resolve($request), $status);
    }
}
