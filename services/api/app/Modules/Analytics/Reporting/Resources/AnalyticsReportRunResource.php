<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Reporting\Resources;

use App\Modules\Analytics\Reporting\Models\AnalyticsReportRun;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A analytics report run as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin AnalyticsReportRun
 */
final class AnalyticsReportRunResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AnalyticsReportRun $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'requestedBy' => $record->requested_by,
            'reportKind' => $record->report_kind,
            'purpose' => $record->purpose,
            'parameters' => $record->parameters,
            'smallestGroup' => $record->smallest_group,
            'documentId' => $record->document_id,
            'status' => $record->status->value,
            'finishedAt' => $record->finished_at?->toIso8601ZuluString(),
            'errorCode' => $record->error_code,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
