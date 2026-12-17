<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Resources;

use App\Modules\Intelligence\AssistedTasks\Models\AiTask;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiTask
 */
final class AiTaskResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiTask $task */
        $task = $this->resource;

        return [
            'id' => $task->id,
            'version' => $task->version,
            'aiRequestId' => $task->ai_request_id,
            'workspaceId' => $task->workspace_id,
            'assignedTo' => $task->assigned_to,
            'title' => $task->title,
            'status' => $task->status->value,
            'decidedBy' => $task->decided_by,
            'decidedAt' => $task->decided_at?->toIso8601ZuluString(),
            'createdAt' => $task->created_at?->toIso8601ZuluString(),
        ];
    }
}
