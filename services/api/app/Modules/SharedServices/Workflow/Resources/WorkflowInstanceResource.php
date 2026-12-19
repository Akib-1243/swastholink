<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Resources;

use App\Modules\SharedServices\Workflow\Models\WorkflowInstance;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A workflow instance as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin WorkflowInstance
 */
final class WorkflowInstanceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var WorkflowInstance $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'workflowKey' => $record->workflow_key,
            'workflowVersion' => $record->workflow_version,
            'subjectType' => $record->subject_type,
            'subjectId' => $record->subject_id,
            'startedBy' => $record->started_by,
            'status' => $record->status->value,
            'finishedAt' => $record->finished_at?->toIso8601ZuluString(),
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
