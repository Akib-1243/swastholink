<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Models;

use App\Modules\Platform\Configuration\Enums\WorkspaceSettingKey;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $workspace_id
 * @property WorkspaceSettingKey $setting_key
 * @property mixed $value
 * @property int $version
 * @property Carbon|null $updated_at
 */
final class WorkspaceSetting extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['workspace_id', 'setting_key', 'value'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['setting_key' => WorkspaceSettingKey::class, 'value' => 'json'];
    }
}
