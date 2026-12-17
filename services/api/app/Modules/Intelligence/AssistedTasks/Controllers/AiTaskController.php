<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Controllers;

use App\Modules\Intelligence\AssistedTasks\Enums\AiTaskStatus;
use App\Modules\Intelligence\AssistedTasks\Models\AiTask;
use App\Modules\Intelligence\AssistedTasks\Policies\AiTaskPolicy;
use App\Modules\Intelligence\AssistedTasks\Queries\AiTaskQuery;
use App\Modules\Intelligence\AssistedTasks\Resources\AiTaskResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The tasks the assistant proposes for a person to do.
 *
 * Only the owner-approved state changes are served here (SL-API-1015 to
 * SL-API-1017). The list, read and create surfaces are still under contract
 * review, so they keep the routes they already have.
 */
final class AiTaskController
{
    public function __construct(
        private AiTaskQuery $tasks,
        private AiTaskPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The person the task is assigned to takes it on. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $task = $this->find($request, $id);
        abort_unless($this->policy->accept($this->user($request), $task), 403, 'You may not accept this task.');

        $task->step($request->integer('version'), AiTaskStatus::Accepted, fn (): array => [
            'decided_by' => $this->user($request)->id,
            'decided_at' => now(),
        ]);
        $this->audit->record($request, 'ai.task.accept', 'ai_task', $task->id);

        return $this->respond($request, $task);
    }

    /** The task will not be done. */
    public function reject(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $task = $this->find($request, $id);
        abort_unless($this->policy->reject($this->user($request), $task), 403, 'You may not reject this task.');

        $task->step($request->integer('version'), AiTaskStatus::Rejected, fn (): array => [
            'decided_by' => $this->user($request)->id,
            'decided_at' => now(),
        ]);
        $this->audit->record($request, 'ai.task.reject', 'ai_task', $task->id);

        return $this->respond($request, $task);
    }

    /** The task is finished. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $task = $this->find($request, $id);
        abort_unless($this->policy->complete($this->user($request), $task), 403, 'You may not complete this task.');

        $task->step($request->integer('version'), AiTaskStatus::Done, fn (): array => [
            'decided_by' => $this->user($request)->id,
            'decided_at' => now(),
        ]);
        $this->audit->record($request, 'ai.task.complete', 'ai_task', $task->id);

        return $this->respond($request, $task);
    }

    private function find(Request $request, string $id): AiTask
    {
        return $this->tasks->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, AiTask $task, int $status = 200): JsonResponse
    {
        return response()->json((new AiTaskResource($task))->resolve($request), $status);
    }
}
