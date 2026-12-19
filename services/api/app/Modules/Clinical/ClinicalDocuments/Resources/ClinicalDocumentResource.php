<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Resources;

use App\Modules\Clinical\ClinicalDocuments\Models\ClinicalDocument;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A filed document as data. The file itself is fetched through
 * `/documents/{id}/download`, which makes its own access decision.
 *
 * @property ClinicalDocument $resource
 */
final class ClinicalDocumentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $document = $this->resource->document;
        $record = $this->resource->record;

        return [
            'id' => $this->resource->id,
            'documentId' => $this->resource->document_id,
            'recordId' => $this->resource->record_id,
            'patientId' => $record?->patient_id,
            'workspaceId' => $record?->workspace_id,
            'recordStatus' => $record?->status?->value,
            'recordVersion' => $record?->version,
            'eventAt' => $record?->event_at?->toIso8601ZuluString(),
            'title' => $document?->title,
            'documentType' => $document?->document_type,
            'contentType' => $document?->content_type,
            'sizeBytes' => $document?->size_bytes,
            'capturedOn' => $document?->captured_on,
            'createdAt' => $this->resource->created_at?->toIso8601ZuluString(),
        ];
    }
}
