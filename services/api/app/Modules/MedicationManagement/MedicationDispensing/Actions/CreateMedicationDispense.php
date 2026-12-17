<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Actions;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationDispensing\Models\MedicationDispense;
use App\Modules\MedicationManagement\MedicationDispensing\Policies\MedicationDispensePolicy;
use App\Modules\MedicationManagement\MedicationDispensing\Requests\StoreMedicationDispenseRequest;
use App\Modules\MedicationManagement\MedicationDispensing\Services\DispensedStock;
use App\Modules\MedicationManagement\MedicationDispensing\Services\PrescribedSupply;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\MedicationManagement\Refills\Enums\RefillRequestStatus;
use App\Modules\MedicationManagement\Refills\Models\RefillRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateMedicationDispense
{
    public function __construct(
        private PrescriptionAccess $prescriptions,
        private MedicationDispensePolicy $policy,
        private PrescribedSupply $supply,
        private DispensedStock $stock,
        private ChangeCareStatus $change,
    ) {}

    public function handle(StoreMedicationDispenseRequest $request, User $user): MedicationDispense
    {
        $workspaceId = $request->string('workspaceId')->toString();
        $itemId = $request->validated('prescriptionItemId');
        $item = $itemId === null ? null : $this->prescriptions->item($user, $itemId);
        $patientId = $item === null ? $request->string('patientId')->toString() : $item->prescription->patientRecord()->patient_id;
        abort_unless($this->policy->dispense($user, $patientId, $workspaceId, $item?->prescription->record_id), 403, 'The patient has not shared prescriptions with this workspace.');
        Workspace::query()->whereKey($workspaceId)->lockForUpdate()->sole();

        $values = ['prescription_item_id' => $item?->id, 'patient_id' => $patientId, 'workspace_id' => $workspaceId, 'medication_id' => $request->validated('medicationId'),
            'batch_id' => $request->validated('batchId')];
        $warehouseId = $request->validated('warehouseId');
        $earlier = MedicationDispense::query()->where('workspace_id', $workspaceId)->where('idempotency_key', $request->validated('idempotencyKey'))->first();
        if ($earlier !== null) {
            $same = $earlier->only(array_keys($values)) === $values && (float) $earlier->quantity === $request->float('quantity')
                && $earlier->stockMovement?->warehouse_id === $warehouseId;
            abort_unless($same, 409, 'This idempotencyKey was used for another dispense.');

            return $earlier;
        }

        $medication = MedicationCatalog::query()->find($values['medication_id']);
        if ($medication === null) {
            throw ValidationException::withMessages(['medicationId' => ['This medicine is not on the list.']]);
        }
        $refillId = $request->validated('refillRequestId');
        if ($item === null) {
            abort_if($medication->needsPrescription(), 422, 'This medicine needs a prescription.');
            abort_if($refillId !== null, 422, 'A refill needs a prescription line.');
        } else {
            $this->prescriptions->lockUsable($item->prescription);
            $this->supply->check($item->refresh(), $medication, $request->float('quantity'));
        }
        if ($item !== null && $refillId !== null) {
            $refill = RefillRequest::query()->where('prescription_item_id', $item->id)->find($refillId);
            if ($refill === null) {
                throw ValidationException::withMessages(['refillRequestId' => ['This refill is not for this medicine.']]);
            }
            $this->change->handle($refill, $refill->version, RefillRequestStatus::Dispensed);
        }

        $dispense = MedicationDispense::query()->create([
            ...$values,
            'dispensed_by' => $user->id,
            'quantity' => $request->validated('quantity'),
            'unit' => $item->quantity_unit ?? $request->validated('unit'),
            'dispensed_at' => Timestamp::from($request, 'dispensedAt') ?? now(),
            'idempotency_key' => $request->validated('idempotencyKey'),
        ]);
        if ($warehouseId !== null) {
            $dispense->update(['stock_movement_id' => $this->stock->take($dispense, $warehouseId, (string) $dispense->batch_id, $user)->id]);
        }

        return $dispense;
    }
}
