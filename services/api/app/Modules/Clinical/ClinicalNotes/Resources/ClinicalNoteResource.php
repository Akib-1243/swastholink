<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalNotes\Resources;

use App\Modules\Clinical\ClinicalNotes\Models\ClinicalNote;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin ClinicalNote
 */
final class ClinicalNoteResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var ClinicalNote $clinicalNote */
        $clinicalNote = $this->resource;

        return [
            'encounterId' => $clinicalNote->encounter_id,
            'body' => $clinicalNote->body,
        ];
    }
}
