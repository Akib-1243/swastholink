<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Resources;

use App\Modules\Intelligence\KnowledgeAccess\Models\KnowledgeSource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin KnowledgeSource
 */
final class KnowledgeSourceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var KnowledgeSource $source */
        $source = $this->resource;

        return [
            'id' => $source->id,
            'version' => $source->version,
            'workspaceId' => $source->workspace_id,
            'documentId' => $source->document_id,
            'title' => $source->title,
            'release' => $source->release,
            'status' => $source->status->value,
            'reviewedBy' => $source->reviewed_by,
            'reviewedAt' => $source->reviewed_at?->toIso8601ZuluString(),
            'reviewDueOn' => $source->review_due_on?->toDateString(),
            'createdAt' => $source->created_at?->toIso8601ZuluString(),
            'updatedAt' => $source->updated_at?->toIso8601ZuluString(),
        ];
    }
}
