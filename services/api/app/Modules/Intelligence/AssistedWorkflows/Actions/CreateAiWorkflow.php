<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Actions;

use App\Modules\Intelligence\AssistedWorkflows\Enums\AiWorkflowStatus;
use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflowDefinition;
use App\Modules\Intelligence\AssistedWorkflows\Policies\AiWorkflowPolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Creates one draft workflow definition for a workspace or the platform. */
final class CreateAiWorkflow
{
    public function __construct(private AiWorkflowPolicy $policy, private AuditService $audit) {}

    /**
     * @param  array{workspace_id?: string|null, workflow_key: string, release: string, definition: array<string, mixed>}  $input
     */
    public function handle(Request $request, array $input): AiWorkflowDefinition
    {
        /** @var User $actor */
        $actor = $request->user();
        $workspaceId = $input['workspace_id'] ?? null;
        abort_unless($this->policy->write($actor, $workspaceId), 403);

        return DB::transaction(function () use ($request, $workspaceId, $input): AiWorkflowDefinition {
            /** @var AiWorkflowDefinition $workflow */
            $workflow = AiWorkflowDefinition::query()->create([
                'workspace_id' => $workspaceId,
                'workflow_key' => $input['workflow_key'],
                'release' => $input['release'],
                'definition' => $input['definition'],
                'status' => AiWorkflowStatus::Draft->value,
            ]);
            $this->audit->record($request, 'ai.workflow.create', 'ai_workflow_definition', $workflow->id, workspaceId: $workspaceId);

            return $workflow;
        });
    }
}
