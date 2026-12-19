<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedTasks\Models;

use App\Modules\Intelligence\AssistedTasks\Enums\AiTaskStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A task the assistant proposes for a person to do.
 *
 * The task belongs to the request that proposed it, so it is read by the
 * person who asked and by the person the task is assigned to.
 *
 * @property string $id
 * @property string $ai_request_id
 * @property string|null $workspace_id
 * @property string|null $assigned_to
 * @property string $title
 * @property AiTaskStatus $status
 * @property string|null $decided_by
 * @property \Illuminate\Support\Carbon|null $decided_at
 * @property int $version
 */
final class AiTask extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['ai_request_id', 'workspace_id', 'assigned_to', 'title', 'status', 'decided_by', 'decided_at'];

    protected $attributes = ['status' => 'proposed', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'decided_at' => 'immutable_datetime',
            'status' => AiTaskStatus::class,
        ];
    }
}
