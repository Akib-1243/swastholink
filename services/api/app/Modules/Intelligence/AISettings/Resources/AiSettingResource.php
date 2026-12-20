<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Resources;

use App\Modules\Intelligence\AISettings\Models\AiSetting;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiSetting
 */
final class AiSettingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiSetting $setting */
        $setting = $this->resource;

        return [
            'id' => $setting->id,
            'taskType' => $setting->task_type,
            'modelKey' => $setting->model_key,
            'configuredModel' => SyntheticRunner::modelFor($setting->task_type),
            'policyVersion' => $setting->policy_version,
            'approvedReviewId' => $setting->approved_review_id,
            'enabled' => $setting->enabled,
            'version' => $setting->version,
            'workspaceId' => $setting->workspace_id,
            'dailyLimit' => $setting->daily_limit,
        ];
    }
}
