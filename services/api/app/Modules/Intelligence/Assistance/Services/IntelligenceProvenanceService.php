<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Modules\Intelligence\Assistance\Models\IntelligenceProvenance;
use InvalidArgumentException;

/** Records which source records one bounded AI request relied on. */
final class IntelligenceProvenanceService
{
    public function record(string $aiRequestId, string $recordId, int $recordVersion): IntelligenceProvenance
    {
        if ($recordVersion < 1) {
            throw new InvalidArgumentException('Invalid record version.');
        }
        $existing = IntelligenceProvenance::query()->where('ai_request_id', $aiRequestId)->where('record_id', $recordId)->first();
        if ($existing !== null) {
            return $existing;
        }
        /** @var IntelligenceProvenance $row */
        $row = IntelligenceProvenance::query()->create([
            'ai_request_id' => $aiRequestId,
            'record_id' => $recordId,
            'record_version' => $recordVersion,
        ]);

        return $row;
    }

    /**
     * @return list<array{record_id: string, record_version: int}>
     */
    public function forRequest(string $aiRequestId): array
    {
        return IntelligenceProvenance::query()->where('ai_request_id', $aiRequestId)->orderBy('id')->get()
            ->map(static fn (IntelligenceProvenance $row): array => [
                'record_id' => $row->record_id,
                'record_version' => (int) $row->record_version,
            ])->all();
    }
}
