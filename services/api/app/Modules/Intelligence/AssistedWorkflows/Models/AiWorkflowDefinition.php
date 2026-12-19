<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Models;

use App\Modules\Intelligence\AssistedWorkflows\Enums\AiWorkflowStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A workflow the assistant may follow.
 *
 * The designed workflow lives in `ai_workflow_definitions`, beside the
 * synthetic `ai_workflows` demo table, because the demo table has a different
 * shape (SL-DB-194).
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $workflow_key
 * @property string $release
 * @property array<string, mixed> $definition
 * @property string|null $approved_by
 * @property AiWorkflowStatus $status
 * @property int $version
 */
final class AiWorkflowDefinition extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'ai_workflow_definitions';

    protected $fillable = ['workspace_id', 'workflow_key', 'release', 'definition', 'approved_by', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'definition' => 'array',
            'status' => AiWorkflowStatus::class,
        ];
    }
}
