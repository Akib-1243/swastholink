<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Whether one synthetic task is enabled and which approved model it uses (SL-DB-196).
 *
 * @property string $id
 * @property string $task_type
 * @property string $model_key
 * @property string $policy_version
 * @property string|null $approved_review_id
 * @property bool $enabled
 * @property int $version
 * @property string|null $workspace_id
 * @property int|null $daily_limit
 */
final class AiSetting extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'ai_settings';

    protected $fillable = ['task_type', 'model_key', 'policy_version', 'approved_review_id', 'enabled', 'workspace_id', 'daily_limit'];

    protected $attributes = ['policy_version' => 'local-v1', 'enabled' => false, 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['enabled' => 'boolean'];
    }
}
