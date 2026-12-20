<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Actions;

use App\Modules\Intelligence\AssistedTasks\Enums\AiTaskStatus;
use App\Modules\Intelligence\AssistedTasks\Models\AiTask;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Creates one assisted task proposed for a person in a workspace or on the platform. */
final class CreateAiTask
{
    public function __construct(private CapabilityResolver $capabilities, private AuditService $audit) {}

    /**
     * @param  array{ai_request_id: string, workspace_id?: string|null, assigned_to?: string|null, title: string}  $input
     */
    public function handle(Request $request, array $input): AiTask
    {
        /** @var User $actor */
        $actor = $request->user();
        $workspaceId = $input['workspace_id'] ?? null;
        $allowed = $workspaceId === null
            ? $this->capabilities->hasPlatformCapability($actor, 'ai.manage')
            : $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
        abort_unless($allowed, 403);

        return DB::transaction(function () use ($request, $input): AiTask {
            /** @var AiTask $task */
            $task = AiTask::query()->create([
                'ai_request_id' => $input['ai_request_id'],
                'workspace_id' => $input['workspace_id'] ?? null,
                'assigned_to' => $input['assigned_to'] ?? null,
                'title' => $input['title'],
                'status' => AiTaskStatus::Proposed->value,
            ]);
            $this->audit->record($request, 'ai.task.create', 'ai_task', $task->id, workspaceId: $task->workspace_id);

            return $task;
        });
    }
}
