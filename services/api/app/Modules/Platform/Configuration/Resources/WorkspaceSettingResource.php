<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Resources;

use App\Modules\Platform\Configuration\Models\WorkspaceSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin WorkspaceSetting
 */
final class WorkspaceSettingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var WorkspaceSetting $setting */
        $setting = $this->resource;

        return [
            'id' => $setting->id,
            'workspaceId' => $setting->workspace_id,
            'settingKey' => $setting->setting_key->value,
            'value' => $setting->value,
            'updatedAt' => $setting->updated_at?->toIso8601ZuluString(),
            'version' => $setting->version,
        ];
    }
}
