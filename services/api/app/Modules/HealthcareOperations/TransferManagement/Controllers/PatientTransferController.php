<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Controllers;

use App\Modules\HealthcareOperations\TransferManagement\Actions\CreatePatientTransfer;
use App\Modules\HealthcareOperations\TransferManagement\Enums\PatientTransferStatus;
use App\Modules\HealthcareOperations\TransferManagement\Models\PatientTransfer;
use App\Modules\HealthcareOperations\TransferManagement\Policies\PatientTransferPolicy;
use App\Modules\HealthcareOperations\TransferManagement\Queries\PatientTransferQuery;
use App\Modules\HealthcareOperations\TransferManagement\Requests\StorePatientTransferRequest;
use App\Modules\HealthcareOperations\TransferManagement\Resources\PatientTransferResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The moves of a patient from one ward to another. */
final class PatientTransferController
{
    public function __construct(
        private PatientTransferQuery $transfers,
        private PatientTransferPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(PatientTransferStatus::class)],
        ]);

        return Page::response($request, $this->transfers->paginate($this->user($request), $filters, Page::size($request)), PatientTransferResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The ward receiving the patient agrees to take them. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $transfer = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $transfer), 403, 'You may not accept this transfer.');

        $transfer->step($request->integer('version'), PatientTransferStatus::Accepted, fn (): array => [
            'accepted_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'patient_transfer.accept', 'patient_transfer', $transfer->id);

        return $this->respond($request, $transfer);
    }

    /** The ward receiving the patient will not take them. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $transfer = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $transfer), 403, 'You may not decline this transfer.');

        $transfer->step($request->integer('version'), PatientTransferStatus::Declined, fn (): array => [
            'accepted_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'patient_transfer.decline', 'patient_transfer', $transfer->id);

        return $this->respond($request, $transfer);
    }

    /** The patient has moved. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $transfer = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $transfer), 403, 'You may not complete this transfer.');

        $transfer->step($request->integer('version'), PatientTransferStatus::Completed, fn (): array => [
            'transferred_at' => now(),
        ]);
        $this->audit->record($request, 'patient_transfer.complete', 'patient_transfer', $transfer->id);

        return $this->respond($request, $transfer);
    }

    /** The transfer will not happen. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $transfer = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $transfer), 403, 'You may not cancel this transfer.');

        $transfer->step($request->integer('version'), PatientTransferStatus::Cancelled);
        $this->audit->record($request, 'patient_transfer.cancel', 'patient_transfer', $transfer->id);

        return $this->respond($request, $transfer);
    }

    /** Asks to move an admitted patient to another ward of the same hospital. */
    public function store(StorePatientTransferRequest $request, CreatePatientTransfer $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'patient_transfer.create', 'patient_transfer', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): PatientTransfer
    {
        return $this->transfers->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, PatientTransfer $transfer, int $status = 200): JsonResponse
    {
        return response()->json((new PatientTransferResource($transfer))->resolve($request), $status);
    }
}
