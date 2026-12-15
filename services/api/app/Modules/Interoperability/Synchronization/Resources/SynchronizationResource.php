<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Synchronization\Resources;

use App\Modules\Interoperability\Synchronization\Models\SynchronizationRun;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SynchronizationRun
 */
final class SynchronizationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var SynchronizationRun $run */
        $run = $this->resource;

        return [
            'id' => $run->id,
            'connectionId' => $run->connection_id,
            'status' => $run->status->value,
            'exchangeCount' => $run->exchange_count,
            'importedCount' => $run->imported_count,
            'cursorBefore' => $run->cursor_before,
            'cursorAfter' => $run->cursor_after,
            'startedAt' => $run->started_at->toIso8601ZuluString(),
            'finishedAt' => $run->finished_at?->toIso8601ZuluString(),
        ];
    }
}
