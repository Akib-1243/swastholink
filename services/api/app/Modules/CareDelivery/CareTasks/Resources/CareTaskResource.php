<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\CareTasks\Models\CareTask;

final class CareTaskResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareTask $task */
        $task = $this->resource;

        return [
            'episodeId' => $task->episode_id,
            'patientId' => $task->patientId(),
            'workspaceId' => $task->workspaceId(),
            'assignedProfessionalId' => $task->assignee?->professional?->id,
            'title' => $task->title,
            'details' => $task->details,
            'dueAt' => $task->due_at?->toIso8601ZuluString(),
            'completedAt' => $task->completed_at?->toIso8601ZuluString(),
            'completedByProfessionalId' => $task->completer?->professional?->id,
        ];
    }
}
