<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Workflow\Models\WorkflowInstance;
use Illuminate\Support\Carbon;

/**
 * Creates a workflow instance. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateWorkflowInstance
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'workflowKey' => 'workflow_key',
        'workflowVersion' => 'workflow_version',
        'subjectType' => 'subject_type',
        'subjectId' => 'subject_id',
        'finishedAt' => 'finished_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['finishedAt'];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): WorkflowInstance
    {
        $record = new WorkflowInstance($this->columns($input));

        $record->save();

        foreach ($input['items'] as $item) {
            $record->items()->create([
                'step_key' => $item['stepKey'] ?? null,
                'position' => $item['position'] ?? null,
                'due_at' => isset($item['dueAt']) ? Carbon::parse($item['dueAt'])->utc() : null,
                'status' => $item['status'] ?? null,
            ]);
        }

        return $record;
    }
}
