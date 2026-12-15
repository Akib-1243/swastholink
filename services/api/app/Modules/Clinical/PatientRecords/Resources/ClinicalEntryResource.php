<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Resources;

use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The content, with the record it belongs to. `record.version` is the version to send with a correction. */
abstract class ClinicalEntryResource extends JsonResource
{
    /**
     * The medical content only. Corrections keep this as history.
     *
     * @return array<string, mixed>
     */
    abstract public function content(): array;

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ClinicalEntry $entry */
        $entry = $this->resource;

        return ['id' => $entry->id, ...$this->content(), 'record' => (new PatientRecordResource($entry->record))->resolve($request)];
    }
}
