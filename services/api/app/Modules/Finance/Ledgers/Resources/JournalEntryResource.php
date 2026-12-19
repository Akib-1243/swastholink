<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Resources;

use App\Modules\Finance\Ledgers\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A journal entry as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin JournalEntry
 */
final class JournalEntryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var JournalEntry $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'entryNumber' => $record->entry_number,
            'currency' => $record->currency,
            'description' => $record->description,
            'sourceType' => $record->source_type,
            'sourceId' => $record->source_id,
            'entryDate' => $record->entry_date?->toDateString(),
            'postedAt' => $record->posted_at?->toIso8601ZuluString(),
            'postedBy' => $record->posted_by,
            'reversesId' => $record->reverses_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
