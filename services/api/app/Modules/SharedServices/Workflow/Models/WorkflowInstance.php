<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Models;

use App\Modules\SharedServices\Workflow\Enums\WorkflowInstanceStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One row of `workflow_instances`.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $workflow_key
 * @property string $workflow_version
 * @property string $subject_type
 * @property string $subject_id
 * @property string|null $started_by
 * @property WorkflowInstanceStatus $status
 * @property \Illuminate\Support\Carbon|null $finished_at
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class WorkflowInstance extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'workflow_instances';

    protected $fillable = [
        'workspace_id',
        'workflow_key',
        'workflow_version',
        'subject_type',
        'subject_id',
        'started_by',
        'status',
        'finished_at',
    ];

    protected $attributes = ['version' => 1, 'status' => 'running'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'finished_at' => 'datetime',
            'version' => 'integer',
            'status' => WorkflowInstanceStatus::class,
        ];
    }

    /**
     * @return HasMany<WorkflowStep, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(WorkflowStep::class, 'instance_id');
    }
}
