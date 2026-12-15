<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalNotes\Requests;

use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;

/** For a new entry and for a correction. */
final class StoreClinicalNoteRequest extends ClinicalEntryRequest
{
    protected function contentRules(): array
    {
        return [
            'encounterId' => ['sometimes', 'nullable', 'uuid'],
            'body' => [$this->need(), 'required', 'string', 'max:20000'],
        ];
    }

    protected function columns(): array
    {
        return ['encounterId' => 'encounter_id', 'body' => 'body'];
    }
}
