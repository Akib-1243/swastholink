<?php

declare(strict_types=1);

namespace Tests\Feature\Intelligence;

use App\Modules\Intelligence\Assistance\DTOs\IntelligenceResultData;
use App\Modules\Intelligence\Assistance\Enums\IntelligenceRequestStatus;
use App\Modules\Intelligence\Assistance\Enums\IntelligenceRiskLevel;
use App\Modules\Intelligence\Assistance\Enums\ReviewStatus;
use InvalidArgumentException;
use Tests\TestCase;

final class HumanReviewEnforcementTest extends TestCase
{
    public function test_review_status_moves_only_forward_from_waiting(): void
    {
        $this->assertTrue(ReviewStatus::Waiting->canBecome(ReviewStatus::Approved));
        $this->assertTrue(ReviewStatus::Waiting->canBecome(ReviewStatus::Rejected));
        $this->assertFalse(ReviewStatus::Waiting->canBecome(ReviewStatus::Waiting));
        $this->assertFalse(ReviewStatus::Approved->canBecome(ReviewStatus::Rejected));
    }

    public function test_every_result_except_a_refusal_requires_review(): void
    {
        $supported = IntelligenceResultData::fromArray(['request_id' => 'r', 'task' => 'assistant', 'status' => 'supported', 'output' => 'A12', 'source_refs' => ['synthetic:report#L1']]);
        $this->assertTrue($supported->requiresReview());
        $refused = IntelligenceResultData::fromArray(['request_id' => 'r', 'task' => 'assistant', 'status' => 'refused', 'output' => 'No.', 'source_refs' => []]);
        $this->assertFalse($refused->requiresReview());
    }

    public function test_result_dto_rejects_an_unknown_status(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IntelligenceResultData::fromArray(['status' => 'diagnosed', 'output' => 'x', 'source_refs' => []]);
    }

    public function test_result_dto_rejects_too_many_source_refs(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IntelligenceResultData::fromArray(['status' => 'supported', 'output' => 'x', 'source_refs' => array_fill(0, 11, 'synthetic:report#L1')]);
    }

    public function test_request_status_finality(): void
    {
        $this->assertFalse(IntelligenceRequestStatus::Queued->isFinal());
        $this->assertFalse(IntelligenceRequestStatus::Processing->isFinal());
        $this->assertTrue(IntelligenceRequestStatus::Completed->isFinal());
        $this->assertTrue(IntelligenceRequestStatus::Escalated->isFinal());
    }

    public function test_moderate_and_high_risk_need_a_clinician(): void
    {
        $this->assertFalse(IntelligenceRiskLevel::Low->requiresClinician());
        $this->assertTrue(IntelligenceRiskLevel::Moderate->requiresClinician());
        $this->assertTrue(IntelligenceRiskLevel::High->requiresClinician());
    }
}
