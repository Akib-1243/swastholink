<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Policies;

use Illuminate\Http\Request;

final class AiGovernanceReviewPolicy
{
    public const TASKS = ['assistant', 'agents', 'clinical_intelligence', 'operational_intelligence', 'population_health', 'knowledge', 'retrieval', 'embeddings', 'documents', 'summarization', 'classification', 'recommendations', 'workflows', 'executions', 'safety', 'evaluation', 'extraction'];

    public function authorize(Request $request): void
    {
        abort_unless(app()->environment(['local', 'testing']), 404);
        $user = $request->user();
        abort_unless($user->hasVerifiedEmail() && $user->roles()->where('scope', 'platform')->where('code', 'platform_admin')->whereHas('capabilities', fn ($query) => $query->where('code', 'ai.manage'))->exists(), 403);
    }
}
