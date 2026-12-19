<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One line of a workflow instance, a row of `workflow_steps`.
 *
 * @property string $id
 * @property string $instance_id
 * @property string $step_key
 * @property int $position
 * @property string|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $due_at
 * @property string|null $completed_by
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property string $status
 * @property int $version
 */
final class WorkflowStep extends Model
{
    use HasUuids;

    protected $table = 'workflow_steps';

    protected $fillable = [
        'instance_id',
        'step_key',
        'position',
        'assigned_to',
        'due_at',
        'completed_by',
        'completed_at',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
            'version' => 'integer',
        ];
    }
}
