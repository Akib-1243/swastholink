<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One bounded request sent to the private AI service (ai_requests).
 *
 * @property string $id
 * @property string $requester_id
 * @property string $patient_id
 * @property string $document_id
 * @property int $document_version
 * @property string $task_type
 * @property string $mode
 * @property string $status
 * @property string $model_key
 * @property string $correlation_id
 * @property Illuminate\Support\Carbon $finished_at
 * @property string|null $error_code
 * @property int $version
 */
final class IntelligenceRequest extends Model
{
    use HasUuids;

    protected $table = 'ai_requests';

    protected $fillable = ['requester_id', 'patient_id', 'document_id', 'document_version', 'task_type', 'mode', 'status', 'model_key', 'correlation_id', 'finished_at', 'workspace_id', 'conversation_id', 'consent_id', 'prompt_version', 'idempotency_key', 'error_code', 'version'];

    protected $attributes = ['mode' => 'synthetic', 'status' => 'queued', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['finished_at' => 'immutable_datetime'];
    }
}
