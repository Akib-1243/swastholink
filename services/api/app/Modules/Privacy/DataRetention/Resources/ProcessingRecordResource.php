<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Resources;

use App\Modules\Privacy\DataRetention\Models\ProcessingRecord;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ProcessingRecord
 */
final class ProcessingRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProcessingRecord $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'purpose' => $record->purpose,
            'dataCategories' => $record->data_categories ?? [],
            'legalBasis' => $record->legal_basis,
            'retentionDays' => (int) $record->retention_days,
            'crossBorderTransfer' => (bool) $record->cross_border_transfer,
            'version' => (int) $record->version,
            'recordedBy' => $record->recorded_by,
            'reviewedAt' => $record->reviewed_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at?->toIso8601ZuluString(),
        ];
    }
}
