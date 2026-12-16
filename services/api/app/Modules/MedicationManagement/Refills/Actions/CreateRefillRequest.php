<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Actions;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\MedicationManagement\Refills\Enums\RefillRequestStatus;
use App\Modules\MedicationManagement\Refills\Models\RefillRequest;
use App\Modules\MedicationManagement\Refills\Requests\StoreRefillRequestRequest;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Validation\ValidationException;

/** The patient asks, or a provider who may read the prescription. Call inside a transaction. */
final class CreateRefillRequest
{
    public function __construct(private PrescriptionAccess $prescriptions, private ProviderWorkspaceQuery $workspaces) {}

    public function handle(StoreRefillRequestRequest $request, User $user): RefillRequest
    {
        $item = $this->prescriptions->item($user, $request->string('prescriptionItemId')->toString());
        $this->prescriptions->lockUsable($item->prescription);
        $pharmacy = $request->validated('pharmacyWorkspaceId');
        if ($pharmacy !== null && $this->workspaces->reviewed()->whereKey($pharmacy)->doesntExist()) {
            throw ValidationException::withMessages(['pharmacyWorkspaceId' => ['This provider is not available.']]);
        }
        abort_if(RefillRequest::query()->where('prescription_item_id', $item->id)->where('status', RefillRequestStatus::Requested)->exists(), 409, 'A refill of this medicine is already requested.');
        abort_if(RefillRequest::approvedFor($item->id) >= $item->refills_allowed, 409, 'This prescription has no refills left. Ask for a new prescription.');

        return RefillRequest::query()->create([
            'prescription_item_id' => $item->id,
            'requested_by' => $user->id,
            'pharmacy_workspace_id' => $pharmacy,
            'requested_at' => now(),
        ]);
    }
}
