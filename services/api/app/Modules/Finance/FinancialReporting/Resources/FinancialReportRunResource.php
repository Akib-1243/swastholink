<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Resources;

use App\Modules\Finance\FinancialReporting\Models\FinancialReportRun;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A financial report run as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin FinancialReportRun
 */
final class FinancialReportRunResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FinancialReportRun $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'requestedBy' => $record->requested_by,
            'reportType' => $record->report_type,
            'periodStart' => $record->period_start?->toDateString(),
            'periodEnd' => $record->period_end?->toDateString(),
            'documentId' => $record->document_id,
            'status' => $record->status->value,
            'finishedAt' => $record->finished_at?->toIso8601ZuluString(),
            'errorCode' => $record->error_code,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
