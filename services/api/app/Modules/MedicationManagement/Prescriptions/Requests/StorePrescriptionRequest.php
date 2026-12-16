<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Requests;

use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;

final class StorePrescriptionRequest extends ClinicalEntryRequest
{
    public function authorize(): bool
    {
        return parent::authorize() && app(ProviderAccess::class)->professional($this->actor()) !== null;
    }

    protected function contentRules(): array
    {
        if ($this->is('*/cancel')) {
            return ['cancelled' => ['required', 'accepted'], 'medication' => ['prohibited'], 'instructions' => ['prohibited'], 'eventAt' => ['prohibited']];
        }

        return [
            'medication' => [$this->need(), 'required', 'string', 'max:255'],
            'instructions' => [$this->need(), 'required', 'string', 'max:2000'],
            'cancelled' => ['missing'],
        ];
    }

    protected function columns(): array
    {
        return $this->is('*/cancel') ? ['cancelled' => 'cancelled'] : ['medication' => 'medication', 'instructions' => 'instructions'];
    }

    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        abort_unless($record->authored_by === $this->actor()->id, 403);
        abort_if($current instanceof Prescription && $current->cancelled, 409);
    }

    public function attributesToSave(): array
    {
        return $this->is('*/cancel') ? ['cancelled' => true] : parent::attributesToSave();
    }
}
