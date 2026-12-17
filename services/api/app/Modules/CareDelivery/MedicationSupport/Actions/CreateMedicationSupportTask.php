<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\MedicationSupport\Models\MedicationSupportTask;
use App\Modules\CareDelivery\MedicationSupport\Requests\StoreMedicationSupportTaskRequest;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\ValidationException;

/** Needs consent for care plans and for the prescription. Call inside a transaction. */
final class CreateMedicationSupportTask
{
    public function __construct(private OpenEpisode $episodes, private PrescriptionAccess $prescriptions) {}

    public function handle(StoreMedicationSupportTaskRequest $request, User $user): MedicationSupportTask
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        $item = $this->prescriptions->item($user, $request->string('prescriptionItemId')->toString());
        if ($item->prescription->patientRecord()->patient_id !== $episode->patient_id) {
            throw ValidationException::withMessages(['prescriptionItemId' => ['This prescription is of another patient.']]);
        }
        $this->prescriptions->lockUsable($item->prescription);
        $due = Timestamp::from($request, 'dueAt');
        abort_if(MedicationSupportTask::query()->where('prescription_item_id', $item->id)->where('due_at', $due)->exists(), 409, 'This dose already has a task.');

        return MedicationSupportTask::query()->create(['episode_id' => $episode->id, 'prescription_item_id' => $item->id, 'due_at' => $due]);
    }
}
