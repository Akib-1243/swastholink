<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Services;

use Illuminate\Support\Facades\DB;

final class AiSettingState
{
    /** Call inside a transaction, before reading or changing reviews or settings. */
    public function lockGovernance(): void
    {
        DB::table('capabilities')->where('code', 'ai.manage')->lockForUpdate()->firstOrFail();
    }

    public function disableAfterReview(string $task, string $model): void
    {
        DB::table('ai_settings')->where('task_type', $task)->update([
            'model_key' => $model,
            'enabled' => false,
            'approved_review_id' => null,
            'version' => DB::raw('version + 1'),
        ]);
    }
}
