<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Resources;

use App\Modules\HealthcareOperations\NursingManagement\Models\NursingNote;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin NursingNote
 */
final class NursingNoteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var NursingNote $note */
        $note = $this->resource;

        return [
            'id' => $note->id,
            'version' => $note->version,
            'recordId' => $note->record_id,
            'stayId' => $note->stay_id,
            'nurseId' => $note->nurse_id,
            'shift' => $note->shift,
            'body' => $note->body,
            'amendsNoteId' => $note->amends_note_id,
            'createdAt' => $note->created_at?->toIso8601ZuluString(),
        ];
    }
}
