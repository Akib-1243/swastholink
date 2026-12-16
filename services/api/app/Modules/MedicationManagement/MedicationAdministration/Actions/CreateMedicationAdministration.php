<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Actions;

use App\Modules\MedicationManagement\MedicationAdministration\Enums\MedicationAdministrationStatus;
use App\Modules\MedicationManagement\MedicationAdministration\Models\MedicationAdministration;
use App\Modules\MedicationManagement\MedicationAdministration\Requests\StoreMedicationAdministrationRequest;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Call inside a transaction. */
final class CreateMedicationAdministration
{
    public function __construct(private PrescriptionAccess $prescriptions) {}

    public function handle(StoreMedicationAdministrationRequest $request, User $user): MedicationAdministration
    {
        $item = $this->prescriptions->item($user, $request->string('prescriptionItemId')->toString());
        $this->prescriptions->authorizeClinician($user, $item->prescription->patientRecord());
        $this->prescriptions->lockUsable($item->prescription);
        $given = Timestamp::from($request, 'administeredAt');
        $scheduled = Timestamp::from($request, 'scheduledAt');
        // The same dose sent twice would look like a double dose.
        abort_if(MedicationAdministration::query()->where('prescription_item_id', $item->id)->where('status', '!=', MedicationAdministrationStatus::EnteredInError)
            ->where(fn ($q) => $given !== null ? $q->where('administered_at', $given) : $q->where('scheduled_at', $scheduled))->exists(), 409, 'This dose is already recorded.');

        return MedicationAdministration::query()->create([
            'prescription_item_id' => $item->id,
            'administered_by' => $user->id,
            'scheduled_at' => $scheduled,
            'administered_at' => $given,
            'dose_text' => $request->validated('doseText') ?? $item->dose_text,
            'status' => $given !== null ? MedicationAdministrationStatus::Given : MedicationAdministrationStatus::Scheduled,
        ]);
    }
}
