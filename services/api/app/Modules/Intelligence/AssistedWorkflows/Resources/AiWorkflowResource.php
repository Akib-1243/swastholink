<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Resources;

use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflowDefinition;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiWorkflowDefinition
 */
final class AiWorkflowResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiWorkflowDefinition $workflow */
        $workflow = $this->resource;

        return [
            'id' => $workflow->id,
            'version' => $workflow->version,
            'workspaceId' => $workflow->workspace_id,
            'workflowKey' => $workflow->workflow_key,
            'release' => $workflow->release,
            'definition' => $workflow->definition,
            'status' => $workflow->status->value,
            'approvedBy' => $workflow->approved_by,
            'createdAt' => $workflow->created_at?->toIso8601ZuluString(),
            'updatedAt' => $workflow->updated_at?->toIso8601ZuluString(),
        ];
    }
}
