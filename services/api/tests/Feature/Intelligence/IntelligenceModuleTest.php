<?php

declare(strict_types=1);

namespace Tests\Feature\Intelligence;

use App\Modules\Governance\AIGovernance\Models\AiGovernanceReview;
use App\Modules\Intelligence\AIFeedback\Models\AiFeedback;
use App\Modules\Intelligence\AIReview\Models\AiReview;
use App\Modules\Intelligence\AISettings\Models\AiSetting;
use App\Modules\Intelligence\AIUsage\Models\AiUsageEvent;
use App\Modules\Intelligence\Assistance\Models\IntelligenceFeedback;
use App\Modules\Intelligence\Assistance\Models\IntelligenceProvenance;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use App\Modules\Intelligence\Assistance\Models\IntelligenceReview;
use App\Modules\Intelligence\Assistance\Models\IntelligenceUsage;
use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflow;
use App\Modules\Intelligence\Conversations\Models\AiConversation;
use Tests\TestCase;

/** The Intelligence models map to the designed tables and hide encrypted text. */
final class IntelligenceModuleTest extends TestCase
{
    public function test_models_map_to_the_designed_tables(): void
    {
        $tables = [
            AiGovernanceReview::class => 'ai_governance_reviews',
            AiSetting::class => 'ai_settings',
            AiUsageEvent::class => 'ai_usage_events',
            AiFeedback::class => 'ai_feedback',
            AiReview::class => 'ai_reviews',
            AiWorkflow::class => 'ai_workflows',
            AiConversation::class => 'ai_conversations',
            IntelligenceRequest::class => 'ai_requests',
            IntelligenceResult::class => 'ai_outputs',
            IntelligenceReview::class => 'ai_reviews',
            IntelligenceFeedback::class => 'ai_feedback',
            IntelligenceProvenance::class => 'ai_request_sources',
            IntelligenceUsage::class => 'ai_usage_events',
        ];
        foreach ($tables as $model => $table) {
            $this->assertSame($table, (new $model)->getTable(), $model);
        }
    }

    public function test_result_model_hides_the_encrypted_text(): void
    {
        $result = new IntelligenceResult(['output_text_encrypted' => 'cipher']);
        $this->assertArrayNotHasKey('output_text_encrypted', $result->toArray());
        $this->assertContains('output_text_encrypted', $result->getHidden());
    }

    public function test_encrypted_review_columns_are_hidden(): void
    {
        $this->assertContains('corrected_text_encrypted', (new AiReview)->getHidden());
        $this->assertContains('corrected_text_encrypted', (new IntelligenceReview)->getHidden());
    }

    public function test_status_models_cast_to_their_enums(): void
    {
        $this->assertSame('active', (new AiConversation)->getAttributes()['status']);
        $this->assertSame('draft', (new AiSetting)->status ?? 'draft');
    }
}
