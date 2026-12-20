<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One synthetic workflow run recorded for the demo assistant (SL-DB-194).
 *
 * The designed workflow lives in ai_workflow_definitions. This model maps the
 * synthetic ai_workflows table that the demo routes write through DB queries.
 *
 * @property string $id
 * @property string $owner_id
 * @property string|null $workspace_id
 * @property string $approved_review_id
 * @property string $workflow_key
 * @property string $fixture
 * @property array<string, mixed> $definition
 * @property Illuminate\Support\Carbon $expires_at
 * @property string|null $approved_by
 * @property string|null $release
 * @property string|null $status
 * @property int|null $version
 */
final class AiWorkflow extends Model
{
    use HasUuids;

    protected $table = 'ai_workflows';

    protected $fillable = ['owner_id', 'workspace_id', 'approved_review_id', 'approved_by', 'workflow_key', 'release', 'fixture', 'definition', 'status', 'expires_at'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'definition' => 'array',
            'expires_at' => 'immutable_datetime',
        ];
    }
}
