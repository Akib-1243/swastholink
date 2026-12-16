<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Requests;

use App\Modules\Clinical\CarePlans\Models\CarePlan;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use Illuminate\Validation\ValidationException;

/** For a new plan and for a correction. The status has its own actions. */
final class StoreCarePlanRequest extends ClinicalEntryRequest
{
    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        $after = ($current instanceof CarePlan ? clone $current : new CarePlan)->fill($this->attributesToSave());
        if ($after->ends_on?->lt($after->starts_on)) {
            throw ValidationException::withMessages(['endsOn' => ['A plan cannot end before it starts.']]);
        }
    }

    protected function contentRules(): array
    {
        return [
            'title' => [$this->need(), 'required', 'string', 'max:200'],
            'goalText' => [$this->need(), 'required', 'string', 'max:10000'],
            'startsOn' => [$this->need(), 'required', 'date_format:Y-m-d', 'after:1900-01-01'],
            'endsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'title', 'goalText' => 'goal_text', 'startsOn' => 'starts_on', 'endsOn' => 'ends_on'];
    }
}
