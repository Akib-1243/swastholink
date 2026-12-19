<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Resources;

use App\Modules\Finance\Ledgers\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'status' => $record->status->value,
            'version' => $record->version,
            'postedAt' => $record->posted_at?->toIso8601ZuluString(),
            'postedBy' => $record->posted_by,
        ];
    }
}
