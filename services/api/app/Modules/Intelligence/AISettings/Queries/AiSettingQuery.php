<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Queries;

use App\Modules\Intelligence\AISettings\Models\AiSetting;
use Illuminate\Database\Eloquent\Collection;

/** Reads the synthetic task settings. */
final class AiSettingQuery
{
    /**
     * @return Collection<int, AiSetting>
     */
    public function all(): Collection
    {
        return AiSetting::query()->orderBy('task_type')->get();
    }

    public function forTask(string $task): ?AiSetting
    {
        /** @var AiSetting|null $setting */
        $setting = AiSetting::query()->where('task_type', $task)->first();

        return $setting;
    }

    public function findOrFail(string $id): AiSetting
    {
        /** @var AiSetting $setting */
        $setting = AiSetting::query()->findOrFail($id);

        return $setting;
    }
}
