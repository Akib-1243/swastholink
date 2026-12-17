<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Requests;

use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;

/** For a new entry and for a correction. */
final class StoreCarePlanRequest extends ClinicalEntryRequest
{
    protected function contentRules(): array
    {
        return [
            'title' => [$this->need(), 'required', 'string', 'max:255'],
            'goalText' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'startsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'endsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:startsOn'],
        ];
    }

    protected function columns(): array
    {
        return [
            'title' => 'title',
            'goalText' => 'goal_text',
            'startsOn' => 'starts_on',
            'endsOn' => 'ends_on',
        ];
    }
}
