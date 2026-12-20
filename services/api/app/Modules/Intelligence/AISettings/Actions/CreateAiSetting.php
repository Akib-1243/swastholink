<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Actions;

use App\Modules\Intelligence\AISettings\Models\AiSetting;
use App\Modules\Intelligence\AISettings\Queries\AiSettingQuery;
use App\Modules\Intelligence\AISettings\Services\AiSettingState;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Creates one disabled synthetic task setting bound to the local policy version. */
final class CreateAiSetting
{
    public function __construct(
        private AiSettingState $state,
        private AiSettingQuery $settings,
        private AuditService $audit,
    ) {}

    public function handle(Request $request, string $task): AiSetting
    {
        return DB::transaction(function () use ($request, $task): AiSetting {
            $this->state->lockGovernance();
            abort_if($this->settings->forTask($task) !== null, 409);
            $id = (string) Str::uuid();
            DB::table('ai_settings')->insert([
                'id' => $id,
                'task_type' => $task,
                'model_key' => SyntheticRunner::modelFor($task),
                'policy_version' => 'local-v1',
                'enabled' => false,
                'version' => 1,
            ]);
            $this->audit->record($request, 'ai.settings.change', 'ai_setting', $id);

            return $this->settings->findOrFail($id);
        });
    }
}
