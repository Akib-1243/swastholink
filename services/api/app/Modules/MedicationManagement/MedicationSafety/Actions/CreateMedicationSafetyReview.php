<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Actions;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyReviewStatus;
use App\Modules\MedicationManagement\MedicationSafety\Models\MedicationSafetyReview;
use App\Modules\MedicationManagement\MedicationSafety\Requests\StoreMedicationSafetyReviewRequest;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Validation\ValidationException;

/** Any provider who may read the prescription can raise an alert, for example the pharmacist. Call inside a transaction. */
final class CreateMedicationSafetyReview
{
    public function __construct(private PrescriptionAccess $prescriptions) {}

    public function handle(StoreMedicationSafetyReviewRequest $request, User $user): MedicationSafetyReview
    {
        $prescription = $this->prescriptions->prescription($user, $request->string('prescriptionId')->toString());
        abort_if(Patient::query()->whereKey($prescription->patientRecord()->patient_id)->where('user_id', $user->id)->exists(), 403, 'Only a provider can raise a safety alert.');
        $this->prescriptions->lockUsable($prescription);
        $itemId = $request->validated('prescriptionItemId');
        if ($itemId !== null && ! $prescription->items->contains('id', $itemId)) {
            throw ValidationException::withMessages(['prescriptionItemId' => ['This line is not on the prescription.']]);
        }
        $code = $request->validated('alertCode');
        abort_if(MedicationSafetyReview::query()->where('prescription_id', $prescription->id)->where('prescription_item_id', $itemId)
            ->where('alert_code', $code)->where('status', SafetyReviewStatus::Open)->exists(), 409, 'This alert is already open.');

        return MedicationSafetyReview::query()->create([
            'prescription_id' => $prescription->id,
            'prescription_item_id' => $itemId,
            'alert_code' => $code,
            'severity' => $request->validated('severity'),
        ]);
    }
}
