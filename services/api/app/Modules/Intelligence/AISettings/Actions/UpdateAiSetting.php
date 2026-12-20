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

/** Enables or disables a synthetic task only on a current approved governance review. */
final class UpdateAiSetting
{
    public function __construct(
        private AiSettingState $state,
        private AiSettingQuery $settings,
        private AuditService $audit,
    ) {}

    /**
     * @param  array{version: int, enabled: bool, approved_review_id?: string|null}  $input
     */
    public function handle(Request $request, string $id, array $input): AiSetting
    {
        return DB::transaction(function () use ($request, $id, $input): AiSetting {
            $this->state->lockGovernance();
            /** @var AiSetting $setting */
            $setting = AiSetting::query()->lockForUpdate()->findOrFail($id);
            abort_unless((int) $setting->version === (int) $input['version'], 409);
            $approval = null;
            if ($input['enabled']) {
                $review = DB::table('ai_governance_reviews')->where('task_type', $setting->task_type)->orderByDesc('revision')->first();
                abort_unless(
                    $review !== null
                    && $setting->model_key === SyntheticRunner::modelFor($setting->task_type)
                    && $review->decision === 'approved'
                    && $review->model_key === $setting->model_key
                    && $review->policy_version === $setting->policy_version
                    && $review->id === ($input['approved_review_id'] ?? null),
                    409
                );
                $approval = $review->id;
            }
            DB::table('ai_settings')->where('id', $id)->update([
                'enabled' => (bool) $input['enabled'],
                'approved_review_id' => $approval,
                'version' => (int) $setting->version + 1,
            ]);
            $this->audit->record($request, 'ai.settings.change', 'ai_setting', $id);

            return $this->settings->findOrFail($id);
        });
    }
}
