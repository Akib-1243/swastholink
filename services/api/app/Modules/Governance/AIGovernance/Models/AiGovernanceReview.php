<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One governance decision about a synthetic AI task (SL-DB-217).
 *
 * @property string $id
 * @property string $task_type
 * @property string $model_key
 * @property string $policy_version
 * @property string $reviewer_id
 * @property string $decision
 * @property Illuminate\Support\Carbon $reviewed_at
 * @property int $revision
 * @property string|null $comment
 * @property string|null $evidence_document_id
 * @property Illuminate\Support\Carbon|null $valid_until
 */
final class AiGovernanceReview extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['task_type', 'model_key', 'policy_version', 'reviewer_id', 'decision', 'reviewed_at', 'revision', 'comment', 'evidence_document_id', 'valid_until'];

    protected $attributes = ['policy_version' => 'local-v1', 'revision' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'immutable_datetime',
            'valid_until' => 'immutable_datetime',
        ];
    }
}
