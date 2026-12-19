<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Actions;

use App\Modules\Clinical\PatientRecords\Actions\AmendClinicalRecord;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\MedicalResponse\PrehospitalCare\Models\PrehospitalRecord;
use App\Modules\Platform\Identity\Models\User;

/**
 * Corrects a prehospital record through the clinical amendment path, so the
 * patient's consent is checked and the text it replaces is kept as history.
 * Call inside a transaction.
 */
final class AmendPrehospitalRecord
{
    public function __construct(private AmendClinicalRecord $amend) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(User $actor, PrehospitalRecord $prehospital, array $input): PrehospitalRecord
    {
        abort_if($prehospital->record_id === null, 409, 'This prehospital record is not part of a patient record.');
        $record = PatientRecord::query()->findOrFail($prehospital->record_id);
        $enteredInError = (bool) ($input['enteredInError'] ?? false);
        abort_if(! $enteredInError && ! array_key_exists('findings', $input) && ! array_key_exists('treatment', $input), 422, 'Give the corrected findings or treatment.');

        $this->amend->handle($actor, $record, (int) $input['version'], (string) $input['reasonCode'], null, $enteredInError,
            $prehospital->only(['findings', 'treatment']));
        if (! $enteredInError) {
            $prehospital->fill(array_intersect_key(['findings' => $input['findings'] ?? null, 'treatment' => $input['treatment'] ?? null], $input))->save();
        }

        return $prehospital->refresh();
    }
}
