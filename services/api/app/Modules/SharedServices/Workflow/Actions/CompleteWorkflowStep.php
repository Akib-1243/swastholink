<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Workflow\Enums\WorkflowInstanceStatus;
use App\Modules\SharedServices\Workflow\Models\WorkflowInstance;
use App\Modules\SharedServices\Workflow\Models\WorkflowStep;

/**
 * Finishes the open step of a running workflow and opens the next waiting one.
 * A step given to someone is finished only by that person or a manager. When
 * no step is left waiting, the workflow is complete. Call inside a transaction.
 */
final class CompleteWorkflowStep
{
    public function handle(User $actor, WorkflowInstance $instance, string $stepId, int $version, bool $manages): WorkflowStep
    {
        abort_unless($instance->status === WorkflowInstanceStatus::Running, 409, 'This workflow is not running.');
        $step = WorkflowStep::query()->where('instance_id', $instance->id)->whereKey($stepId)->lockForUpdate()->firstOrFail();
        abort_unless($manages || $step->assigned_to === null || $step->assigned_to === $actor->id, 403, 'This step is given to someone else.');
        abort_unless($step->status === 'open', 409, 'Only the open step can be completed.');
        abort_unless((int) $step->version === $version, 409, 'The step changed; reload it.');
        $step->forceFill(['status' => 'done', 'completed_by' => $actor->id, 'completed_at' => now(), 'version' => $version + 1])->save();

        $next = WorkflowStep::query()->where('instance_id', $instance->id)->where('status', 'waiting')
            ->orderBy('position')->lockForUpdate()->first();
        if ($next !== null) {
            $next->forceFill(['status' => 'open', 'version' => (int) $next->version + 1])->save();
        } else {
            $instance->step($instance->version, WorkflowInstanceStatus::Completed, fn (): array => ['finished_at' => now()]);
        }

        return $step->refresh();
    }
}
